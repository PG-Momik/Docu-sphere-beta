// src/WindowManager.js - Manages Electron browser windows
import { BrowserWindow } from 'electron';

export class WindowManager {
    constructor(isDevelopment = false) {
        this.isDevelopment = isDevelopment;
        this.mainWindow = null;
    }

    async createWindow() {
        this.mainWindow = new BrowserWindow({
            width: 1200,
            height: 800,
            webPreferences: {
                nodeIntegration: false,
                contextIsolation: true,
                webSecurity: false
            }
        });

        return this.mainWindow;
    }

    async loadApplication(window, serverUrl) {
        try {
            await window.loadURL(serverUrl);
        } catch (error) {
            console.error('loadURL failed, trying /index.php fallback:', error);
            await window.loadURL(`${serverUrl}/index.php`);
        }

        if (this.isDevelopment) {
            window.webContents.openDevTools();
        }
    }

    getMainWindow() {
        return this.mainWindow;
    }

    closeWindow() {
        if (this.mainWindow && !this.mainWindow.isDestroyed()) {
            this.mainWindow.close();
            this.mainWindow = null;
        }
    }
}