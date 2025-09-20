// resources/js/Utils/electronHelpers.ts

/**
 * Check if the app is running inside Electron
 */
export function isElectron(): boolean {
    // Electron exposes `process.versions.electron`
    return !!(typeof process !== "undefined" && (process as any).versions?.electron);
}

/**
 * Get the Electron ipcRenderer safely
 */
export function getIpcRenderer(): any | null {
    if (isElectron()) {
        try {
            // eslint-disable-next-line @typescript-eslint/no-var-requires
            return (window as any).require?.("electron").ipcRenderer || null;
        } catch {
            return null;
        }
    }
    return null;
}

/**
 * Send IPC message if in Electron
 */
export function sendIpc(channel: string, ...args: any[]): void {
    const ipc = getIpcRenderer();
    if (ipc) {
        ipc.send(channel, ...args);
    }
}

/**
 * Listen for IPC message if in Electron
 */
export function onIpc(channel: string, callback: (...args: any[]) => void): void {
    const ipc = getIpcRenderer();
    if (ipc) {
        ipc.on(channel, (_, ...args) => callback(...args));
    }
}
