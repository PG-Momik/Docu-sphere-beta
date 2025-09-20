// src/AppManager.js - Handles application setup and orchestration
import { FileManager } from './FileManager.js';
import { ServerManager } from './ServerManager.js';
import { ProcessManager } from './ProcessManager.js';

export class AppManager {
    constructor(isDevelopment = false) {
        this.isDevelopment = isDevelopment;
        this.fileManager = new FileManager(isDevelopment);
        this.serverManager = new ServerManager(isDevelopment);
        this.processManager = new ProcessManager(isDevelopment);
    }

    async setup() {
        if (this.isDevelopment) {
            console.log('Dev mode: starting Vite + FrankenPHP');
            await this.processManager.startViteDev();
        } else {
            console.log('Prod mode: preparing packaged application');
            await this.fileManager.preparePackagedApp();
        }

        const serverUrl = await this.serverManager.startServer();
        console.log('Server started at:', serverUrl);

        return serverUrl;
    }

    cleanup() {
        this.processManager.cleanup();
        this.serverManager.cleanup();
    }
}