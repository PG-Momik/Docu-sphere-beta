// main.js - Entry point with proper port cleanup
import { app, BrowserWindow } from 'electron';
import { AppManager } from './src/AppManager.js';
import { ProcessManager } from './src/ProcessManager.js';
import { WindowManager } from './src/WindowManager.js';

let appManager = null;
let processManager = null;
let windowManager = null;

const isDevelopment = process.argv.includes('--dev');

async function initialize() {
    try {
        appManager = new AppManager(isDevelopment);
        processManager = new ProcessManager(isDevelopment);
        windowManager = new WindowManager(isDevelopment);

        const serverUrl = await appManager.setup();
        const window = await windowManager.createWindow();

        await windowManager.loadApplication(window, serverUrl);

        console.log('Application initialized successfully');
    } catch (error) {
        console.error('Failed to initialize application:', error);
        await cleanup();
        app.quit();
    }
}

async function cleanup() {
    console.log('Starting cleanup...');

    try {
        if (processManager) {
            processManager.cleanup();
        }

        if (appManager) {
            appManager.cleanup();
        }

        if (windowManager) {
            windowManager.closeWindow();
        }

        console.log('✅ Cleanup completed');
    } catch (error) {
        console.error('Error during cleanup:', error);
    }
}

// App lifecycle events
app.on('ready', initialize);

app.on('window-all-closed', async () => {
    console.log('All windows closed, cleaning up...');
    await cleanup();

    if (process.platform !== 'darwin') {
        app.quit();
    }
});

app.on('before-quit', async (event) => {
    console.log('App is quitting, performing cleanup...');
    event.preventDefault(); // Prevent immediate quit

    await cleanup();

    // Now allow the app to quit
    app.exit(0);
});

app.on('activate', async () => {
    if (BrowserWindow.getAllWindows().length === 0) {
        await initialize();
    }
});

// Process cleanup for unexpected termination
process.on('SIGINT', async () => {
    console.log('Received SIGINT, cleaning up...');
    await cleanup();
    process.exit(0);
});

process.on('SIGTERM', async () => {
    console.log('Received SIGTERM, cleaning up...');
    await cleanup();
    process.exit(0);
});

// Handle uncaught exceptions
process.on('uncaughtException', async (error) => {
    console.error('Uncaught Exception:', error);
    await cleanup();
    process.exit(1);
});

process.on('unhandledRejection', async (reason, promise) => {
    console.error('Unhandled Rejection at:', promise, 'reason:', reason);
    await cleanup();
    process.exit(1);
});