// src/ProcessManager.js - Manages development processes like Vite
import { spawn } from 'child_process';
import path from 'path';

export class ProcessManager {
    constructor(isDevelopment = false) {
        this.isDevelopment = isDevelopment;
        this.viteProcess = null;
    }

    async startViteDev() {
        if (!this.isDevelopment) return;

        return new Promise((resolve) => {
            this.viteProcess = spawn('npm', ['run', 'dev'], {
                cwd: path.join(process.cwd(), 'application'),
                stdio: ['ignore', 'pipe', 'pipe'],
                shell: true
            });

            this.viteProcess.stdout.on('data', (data) => {
                const message = data.toString();
                console.log(`Vite: ${message.trim()}`);

                if (message.includes('ready in') || message.includes('Local:')) {
                    setTimeout(resolve, 1000);
                }
            });

            this.viteProcess.stderr.on('data', (data) => {
                console.error(`Vite Error: ${data.toString()}`);
            });

            this.viteProcess.on('error', (error) => {
                console.error('Vite process error:', error);
                resolve(); // Don't block startup on Vite errors
            });

            // Fallback resolve after 6 seconds
            setTimeout(resolve, 6000);
        });
    }

    async buildAssets() {
        return new Promise((resolve, reject) => {
            const buildProcess = spawn('npm', ['run', 'build'], {
                cwd: path.join(process.cwd(), 'application'),
                stdio: ['ignore', 'pipe', 'pipe'],
                shell: true
            });

            let buildError = '';

            buildProcess.stderr.on('data', (data) => {
                buildError += data.toString();
                console.error(`Build Error: ${data.toString()}`);
            });

            buildProcess.stdout.on('data', (data) => {
                console.log(`Build: ${data.toString()}`);
            });

            buildProcess.on('close', (code) => {
                if (code === 0) {
                    resolve();
                } else {
                    reject(new Error(`Build failed with code ${code}: ${buildError}`));
                }
            });

            buildProcess.on('error', (error) => {
                reject(error);
            });
        });
    }

    cleanup() {
        if (this.viteProcess) {
            this.viteProcess.kill('SIGTERM');
            this.viteProcess = null;
        }
    }
}