// src/ServerManager.js - Manages FrankenPHP server lifecycle
import { spawn } from 'child_process';
import { app } from 'electron';
import path from 'path';
import fs from 'fs';
import { NetworkUtils } from './NetworkUtils.js';
import { FileManager } from './FileManager.js';

export class ServerManager {
    constructor(isDevelopment = false) {
        this.isDevelopment = isDevelopment;
        this.serverProcess = null;
        this.serverPort = null;
        this.fileManager = new FileManager(isDevelopment);
    }

    async startServer() {
        this.serverPort = await NetworkUtils.findAvailablePort(8000);

        let backendPath, binaryToRun, dbPathOverride;

        if (app.isPackaged && !this.isDevelopment) {
            const prepared = await this.fileManager.preparePackagedApp();
            backendPath = prepared.writableAppPath;
            binaryToRun = prepared.binaryPathToRun;
            dbPathOverride = prepared.writableDbPath;
        } else {
            const paths = this.fileManager.getApplicationPaths();
            backendPath = paths.applicationPath;
            binaryToRun = paths.binaryPath;
            dbPathOverride = paths.dbPath;
        }

        console.log('Starting FrankenPHP on port', this.serverPort);
        console.log('Using backend cwd:', backendPath);
        console.log('FrankenPHP binary:', binaryToRun);

        await this.ensureBinaryExecutable(binaryToRun);
        await this.fileManager.clearBootstrapCache(backendPath);

        const env = this.createEnvironment(dbPathOverride);

        this.serverProcess = spawn(binaryToRun, [
            'php-server',
            '--listen', `127.0.0.1:${this.serverPort}`,
            '--root', path.join(backendPath, 'public')
        ], {
            cwd: backendPath,
            stdio: ['ignore', 'pipe', 'pipe'],
            env
        });

        this.setupServerLogging();

        const serverUrl = `http://127.0.0.1:${this.serverPort}`;
        return NetworkUtils.waitForServer(serverUrl, 30000);
    }

    async ensureBinaryExecutable(binaryPath) {
        try {
            if (fs.existsSync(binaryPath)) {
                try {
                    fs.accessSync(binaryPath, fs.constants.X_OK);
                } catch (error) {
                    try {
                        fs.chmodSync(binaryPath, 0o755);
                        console.log('Made binary executable');
                    } catch (chmodError) {
                        console.warn('Failed to make binary executable:', chmodError);
                    }
                }
            } else {
                throw new Error('FrankenPHP binary not found: ' + binaryPath);
            }
        } catch (error) {
            console.error('Binary not executable or missing:', error);
            throw error;
        }
    }


    createEnvironment(dbPathOverride) {
        // Force production mode for packaged apps
        const isPackagedProduction = app.isPackaged && !this.isDevelopment;

        const env = {
            ...process.env,
            // Critical Laravel environment variables
            APP_ENV: isPackagedProduction ? 'production' : (this.isDevelopment ? 'local' : 'production'),
            APP_DEBUG: isPackagedProduction ? 'false' : (this.isDevelopment ? 'true' : 'false'),
            NODE_ENV: isPackagedProduction ? 'production' : 'development',

            // Force Vite to NOT use dev server in packaged apps
            VITE_DEV_SERVER_URL: isPackagedProduction ? '' : process.env.VITE_DEV_SERVER_URL || '',

            // Other Laravel config
            APP_URL: `http://127.0.0.1:${this.serverPort}`,
            LOG_CHANNEL: 'stderr',

            // Ensure Laravel uses built assets
            MIX_DEV_SERVER_URL: '', // Legacy Laravel Mix
            ASSET_URL: isPackagedProduction ? `/` : process.env.ASSET_URL || ''
        };

        if (dbPathOverride && fs.existsSync(dbPathOverride)) {
            env.DB_CONNECTION = 'sqlite';
            env.DB_DATABASE = dbPathOverride;
        }

        return env;
    }

    setupServerLogging() {
        this.serverProcess.stdout.on('data', (data) => {
            const output = data.toString();
            console.log('[FrankenPHP stdout]', output.trim());
        });

        this.serverProcess.stderr.on('data', (data) => {
            const output = data.toString();
            console.error('[FrankenPHP stderr]', output.trim());
        });

        this.serverProcess.on('close', (code) => {
            console.log('FrankenPHP exited with code', code);
        });

        this.serverProcess.on('error', (error) => {
            console.error('FrankenPHP spawn error:', error);
        });
    }

    cleanup() {
        return new Promise((resolve) => {
            if (this.serverProcess && !this.serverProcess.killed) {
                console.log(`Shutting down FrankenPHP server on port ${this.serverPort}...`);

                let cleanupCompleted = false;

                const completeCleanup = () => {
                    if (!cleanupCompleted) {
                        cleanupCompleted = true;
                        this.serverProcess = null;
                        this.serverPort = null;
                        console.log('FrankenPHP server stopped and port freed');
                        resolve();
                    }
                };

                // Try graceful shutdown first
                this.serverProcess.kill('SIGTERM');

                // Wait for process to exit gracefully
                this.serverProcess.on('close', (code) => {
                    console.log(`FrankenPHP process exited with code ${code}`);
                    completeCleanup();
                });

                // Force kill after 5 seconds if still running
                setTimeout(() => {
                    if (this.serverProcess && !this.serverProcess.killed) {
                        console.log('Force killing FrankenPHP process...');
                        this.serverProcess.kill('SIGKILL');
                        setTimeout(completeCleanup, 1000);
                    } else if (!cleanupCompleted) {
                        completeCleanup();
                    }
                }, 5000);

            } else {
                console.log('No server process to cleanup');
                resolve();
            }
        });
    }
}