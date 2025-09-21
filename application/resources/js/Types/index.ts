/**
 * =================================================================
 * TYPE DEFINITIONS
 *
 * This file contains all the core TypeScript interfaces for the
 * application's data models, mirroring the Laravel backend.
 * Centralizing them here ensures consistency across all Vue components.
 * =================================================================
 */

// --- Database Model Interfaces ---

/**
 * Represents a single Tag from the 'tags' table.
 */
export interface Tag {
    id: number;
    name: string;
    color: string | null;
    documents_count?: number; // Will exist if using withCount() in Laravel
    created_at: string;
    updated_at: string;
}

/**
 * Represents a single revision from the 'document_revisions' table.
 */
export interface DocumentRevision {
    id: number;
    document_id: number;
    content: string;
    version_name: string | null;
    created_at: string;
    updated_at: string;
}

/**
 * Represents a Document or Folder from the 'documents' table.
 * This is the primary data model for our content.
 */
export interface Document {
    id: number;
    title: string;
    content: string | null;
    is_folder: boolean;
    is_starred: boolean;
    is_draft: boolean;
    disabled: boolean;
    url: string | null;
    parent_id: number | null;
    order: number;
    children?: Document[]; // Manually constructed for the tree view
    tags?: Tag[]; // Eager-loaded relationship
    revisions?: DocumentRevision[]; // Eager-loaded relationship
    created_at: string;
    updated_at: string;
    deleted_at: string | null;
}


// --- UI & Component-Specific Interfaces ---

/**
 * Defines the structure for an item in the Naive UI Menu component.
 * It's derived from Document data but formatted for the UI.
 */
export interface MenuOption {
    label: string;
    key: string;
    url?: string;
    children?: MenuOption[];
    icon?: () => VNode; // Naive UI's render function for icons
    disabled?: boolean;
    type: 'folder' | 'document' | 'special-view' | 'divider';
    // Optional meta property to store original data for context menus, etc.
    meta?: {
        documentId?: number;
    };
}


// --- Inertia Page Props Interface ---

/**
 * Defines the shape of props that are shared with every Inertia page.
 * This provides type safety for `usePage().props`.
 */
export interface PageProps {
    auth: {
        user: {
            id: number;
            name: string;
            email: string;
        } | null;
    };
    documentTree: Document[];
    draftCount: number;
    // Add any other globally shared props here
}