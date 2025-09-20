// src/FileManager.js - Handles file operations, copying, and path management
import { app } from 'electron';
import path from 'path';
import fs from 'fs';
import { promises as fsPromises } from 'fs';

export class FileManager {
    constructor(isDevelopment = false) {
        this.isDevelopment = isDevelopment;
    }

    getResourceApplicationPath() {
        return path.join(process.resourcesPath, 'application');
    }

    getResourceBinaryPath() {
        const platform = process.platform;
        const binaryName = platform === 'win32' ? 'todo.exe' : 'todo';
        const platformSubdir = platform === 'darwin' ? 'darwin' :
            platform === 'win32' ? 'win32' : 'linux';
        return path.join(process.resourcesPath, 'server', platformSubdir, binaryName);
    }

    getDevApplicationPath() {
        return path.join(process.cwd(), 'application');
    }

    getDevBinaryPath() {
        const platform = process.platform;
        const binaryName = platform === 'win32' ? 'todo.exe' : 'todo';
        const platformSubdir = platform === 'darwin' ? 'darwin' :
            platform === 'win32' ? 'win32' : 'linux';
        return path.join(process.cwd(), 'resources', 'server', platformSubdir, binaryName);
    }

    getWritablePaths() {
        const platform = process.platform;
        const binaryName = platform === 'win32' ? 'todo.exe' : 'todo';
        const platformSubdir = platform === 'darwin' ? 'darwin' :
            platform === 'win32' ? 'win32' : 'linux';

        const writableRoot = path.join(app.getPath('userData'), 'application');
        const writableBinDir = path.join(app.getPath('userData'), 'server', platformSubdir);
        const localBinaryPath = path.join(writableBinDir, binaryName);

        return { writableRoot, writableBinDir, localBinaryPath };
    }

    async copyRecursive(src, dest) {
        if (fsPromises.cp) {
            await fsPromises.cp(src, dest, { recursive: true });
            return;
        }

        // Fallback for older Node versions
        await fsPromises.mkdir(dest, { recursive: true });
        const entries = await fsPromises.readdir(src, { withFileTypes: true });

        for (const entry of entries) {
            const srcPath = path.join(src, entry.name);
            const destPath = path.join(dest, entry.name);

            if (entry.isDirectory()) {
                await this.copyRecursive(srcPath, destPath);
            } else if (entry.isSymbolicLink()) {
                const link = await fsPromises.readlink(srcPath);
                await fsPromises.symlink(link, destPath);
            } else {
                await fsPromises.copyFile(srcPath, destPath);
            }
        }
    }

    async ensureStorageDirectories(writableRoot) {
        const storageSubdirs = [
            path.join(writableRoot, 'storage'),
            path.join(writableRoot, 'storage', 'app'),
            path.join(writableRoot, 'storage', 'framework'),
            path.join(writableRoot, 'storage', 'framework', 'views'),
            path.join(writableRoot, 'storage', 'framework', 'cache'),
            path.join(writableRoot, 'storage', 'framework', 'sessions'),
            path.join(writableRoot, 'storage', 'logs'),
            path.join(writableRoot, 'bootstrap', 'cache')
        ];

        for (const dir of storageSubdirs) {
            try {
                await fsPromises.mkdir(dir, { recursive: true });
            } catch (error) {
                console.warn(`Failed to create directory ${dir}:`, error);
            }
        }
    }

    async clearDirectory(dirPath) {
        try {
            if (fs.existsSync(dirPath)) {
                const items = await fsPromises.readdir(dirPath);
                for (const item of items) {
                    const itemPath = path.join(dirPath, item);
                    const stat = await fsPromises.stat(itemPath);

                    if (stat.isDirectory()) {
                        // Recursively clear subdirectories but keep the directory
                        await this.clearDirectory(itemPath);
                    } else {
                        // Delete cache files but keep .gitignore and .gitkeep
                        if (item !== '.gitignore' && item !== '.gitkeep') {
                            try {
                                await fsPromises.unlink(itemPath);
                                console.log(`Cleared cache file: ${item}`);
                            } catch (error) {
                                console.warn(`Failed to delete ${itemPath}:`, error.message);
                            }
                        }
                    }
                }
            }
        } catch (error) {
            console.warn(`Failed to clear directory ${dirPath}:`, error.message);
        }
    }

    async clearAllCaches(appPath) {
        console.log('Clearing all Laravel caches...');

        const cachePaths = [
            // Bootstrap cache
            path.join(appPath, 'bootstrap', 'cache'),
            // Framework caches
            path.join(appPath, 'storage', 'framework', 'cache'),
            path.join(appPath, 'storage', 'framework', 'views'),
            path.join(appPath, 'storage', 'framework', 'sessions'),
            // Application cache
            path.join(appPath, 'storage', 'app', 'cache'),
        ];

        for (const cachePath of cachePaths) {
            await this.clearDirectory(cachePath);
        }

        console.log('All Laravel caches cleared');
    }

    async clearBootstrapCache(appPath) {
        const bootstrapCacheDir = path.join(appPath, 'bootstrap', 'cache');

        try {
            if (fs.existsSync(bootstrapCacheDir)) {
                const items = await fsPromises.readdir(bootstrapCacheDir);
                for (const item of items) {
                    if (item.endsWith('.php') || item.endsWith('.json')) {
                        try {
                            await fsPromises.unlink(path.join(bootstrapCacheDir, item));
                            console.log(`Removed bootstrap cache file: ${item}`);
                        } catch (error) {
                            console.warn(`Failed to remove cache file ${item}:`, error);
                        }
                    }
                }
            }
        } catch (error) {
            console.warn('Failed to clean bootstrap cache (non-fatal):', error);
        }
    }

    async setupDatabase(writableRoot) {
        const packagedDbInCopy = path.join(writableRoot, 'storage', 'app', 'database.sqlite');

        if (fs.existsSync(packagedDbInCopy)) {
            try {
                await fsPromises.chmod(packagedDbInCopy, 0o666);
            } catch (error) {
                console.warn('Failed to set database permissions:', error);
            }
        } else {
            // Copy from resource if exists
            const resourceDb = path.join(this.getResourceApplicationPath(), 'storage', 'app', 'database.sqlite');
            if (fs.existsSync(resourceDb)) {
                try {
                    await fsPromises.copyFile(resourceDb, packagedDbInCopy);
                    await fsPromises.chmod(packagedDbInCopy, 0o666);
                } catch (error) {
                    console.warn('Failed to copy/setup database:', error);
                }
            }
        }

        return packagedDbInCopy;
    }

    async preparePackagedApp() {
        const resourceApp = this.getResourceApplicationPath();
        const resourceBinary = this.getResourceBinaryPath();
        const { writableRoot, writableBinDir, localBinaryPath } = this.getWritablePaths();

        // Ensure directories exist
        await fsPromises.mkdir(writableBinDir, { recursive: true });

        // ALWAYS copy fresh - remove existing app if it exists
        console.log('Copying packaged Laravel app to writable userData (fresh copy)...');
        try {
            if (fs.existsSync(writableRoot)) {
                console.log('Removing existing app copy for fresh update...');
                await fsPromises.rm(writableRoot, { recursive: true, force: true });
            }

            // Create fresh directory
            await fsPromises.mkdir(writableRoot, { recursive: true });

            // Copy application files
            await this.copyRecursive(resourceApp, writableRoot);

            // Clear ALL caches after copying
            await this.clearAllCaches(writableRoot);

            // Ensure built assets exist
            const buildDir = path.join(writableRoot, 'public', 'build');
            const manifestFile = path.join(buildDir, 'manifest.json');

            if (!fs.existsSync(buildDir)) {
                console.warn('No built assets found in public/build - make sure to run "npm run build" before packaging');
            } else if (!fs.existsSync(manifestFile)) {
                console.warn('No manifest.json found - assets may not have built correctly');
            } else {
                console.log('Built assets and manifest.json found in public/build');
                // Log what assets were found
                try {
                    const manifest = JSON.parse(await fsPromises.readFile(manifestFile, 'utf8'));
                    console.log('📦 Found assets:', Object.keys(manifest));
                } catch (error) {
                    console.warn('Could not read manifest.json:', error.message);
                }
            }

        } catch (error) {
            console.error('Failed to copy application:', error);
            throw error;
        }

        // Copy and setup binary with improved error handling
        let binaryPathToRun = resourceBinary;
        if (fs.existsSync(resourceBinary)) {
            try {
                // Check if target already exists and is executable
                if (fs.existsSync(localBinaryPath)) {
                    try {
                        fs.accessSync(localBinaryPath, fs.constants.X_OK);
                        binaryPathToRun = localBinaryPath;
                        console.log('Using existing writable binary:', localBinaryPath);
                    } catch {
                        // Not executable, try to copy
                        await fsPromises.copyFile(resourceBinary, localBinaryPath);
                        await fsPromises.chmod(localBinaryPath, 0o755);
                        binaryPathToRun = localBinaryPath;
                        console.log('Copied FrankenPHP binary to writable location:', localBinaryPath);
                    }
                } else {
                    await fsPromises.copyFile(resourceBinary, localBinaryPath);
                    await fsPromises.chmod(localBinaryPath, 0o755);
                    binaryPathToRun = localBinaryPath;
                    console.log('Copied FrankenPHP binary to writable location:', localBinaryPath);
                }
            } catch (error) {
                if (error.code === 'ETXTBSY') {
                    console.log('Binary is in use (AppImage), using resource binary directly');
                } else {
                    console.warn('Copy/chmod of binary failed, using resource binary:', error.message);
                }
            }
        } else {
            console.warn('Resource FrankenPHP binary missing at:', resourceBinary);
        }

        await this.ensureStorageDirectories(writableRoot);
        const writableDbPath = await this.setupDatabase(writableRoot);

        return {
            writableAppPath: writableRoot,
            binaryPathToRun,
            writableDbPath
        };
    }

    getApplicationPaths() {
        if (this.isDevelopment) {
            return {
                applicationPath: this.getDevApplicationPath(),
                binaryPath: this.getDevBinaryPath(),
                dbPath: path.join(this.getDevApplicationPath(), 'storage', 'app', 'database.sqlite')
            };
        }

        // For packaged apps, paths are determined by preparePackagedApp()
        return null;
    }
}