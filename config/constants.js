const path = require('path');
const { app } = require('electron');

const IS_DEVELOPMENT = process.argv.includes('--dev');

const getResourcePaths = () => {
    const platform = process.platform;
    const binaryName = platform === 'win32' ? 'todo.exe' : 'todo';
    const platformSubdir = platform === 'darwin' ? 'macos' : platform === 'win32' ? 'windows' : 'linux';

    return {
        application: path.join(process.resourcesPath, 'app', 'application'),
        binary: path.join(process.resourcesPath, 'app', 'server', platformSubdir, binaryName),
        platformSubdir,
        binaryName
    };
};

const getDevPaths = () => {
    const platform = process.platform;
    const binaryName = platform === 'win32' ? 'todo.exe' : 'todo';
    const platformSubdir = platform === 'darwin' ? 'macos' : platform === 'win32' ? 'windows' : 'linux';

    // For development, paths are relative to the project root
    const projectRoot = path.join(__dirname, '..', '..');

    return {
        application: path.join(projectRoot, 'application'),
        vite: path.join(projectRoot, 'application'),
        binary: path.join(projectRoot, 'resources', 'server', platformSubdir, binaryName)
    };
};

const getWritablePaths = () => {
    const platform = process.platform;
    const binaryName = platform === 'win32' ? 'todo.exe' : 'todo';
    const platformSubdir = platform === 'darwin' ? 'macos' : platform === 'win32' ? 'windows' : 'linux';

    return {
        app: path.join(app.getPath('userData'), 'application'),
        binaryDir: path.join(app.getPath('userData'), 'server', platformSubdir),
        binary: path.join(app.getPath('userData'), 'server', platformSubdir, binaryName)
    };
};

// Helper to check if a path exists
const pathExists = (path) => {
    try {
        require('fs').accessSync(path);
        return true;
    } catch {
        return false;
    }
};

// Find the actual binary path (with fallbacks)
const findBinaryPath = () => {
    const platform = process.platform;
    const binaryName = platform === 'win32' ? 'todo.exe' : 'todo';
    const platformSubdir = platform === 'darwin' ? 'macos' : platform === 'win32' ? 'windows' : 'linux';

    const possiblePaths = [
        // Development paths
        path.join(__dirname, '..', '..', 'resources', 'server', platformSubdir, binaryName),
        path.join(__dirname, '..', '..', 'server', platformSubdir, binaryName),
        path.join(__dirname, '..', '..', 'todo'),

        // Production paths
        path.join(process.resourcesPath, 'app', 'server', platformSubdir, binaryName),
        path.join(process.resourcesPath, 'server', platformSubdir, binaryName),
    ];

    for (const possiblePath of possiblePaths) {
        if (pathExists(possiblePath)) {
            return possiblePath;
        }
    }

    return null;
};

module.exports = {
    IS_DEVELOPMENT,
    getResourcePaths,
    getDevPaths,
    getWritablePaths,
    findBinaryPath,
    pathExists
};