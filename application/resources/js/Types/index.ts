// Define your TypeScript interfaces to match Laravel models
export interface Document {
    id: number;
    title: string;
    content: string;
    is_folder: boolean;
    is_starred: boolean;
    is_draft: boolean;
    parent_id?: number;
    order: number;
    tags?: Tag[];
    revisions?: DocumentRevision[];
    children?: Document[];
    created_at: string;
    updated_at: string;
    deleted_at?: string;
}

export interface DocumentRevision {
    id: number;
    document_id: number;
    content: string;
    version_name: string;
    created_at: string;
    updated_at: string;
}

export interface Tag {
    id: number;
    name: string;
    color?: string;
    documents_count?: number;
    created_at: string;
    updated_at: string;
}

export interface MenuOption {
    label: string;
    key: string;
    url?: string;
    children?: MenuOption[];
    icon?: any;
    disabled?: boolean;
    badge?: number;
    type: 'folder' | 'document' | 'special-view' | 'external-link' | 'divider';
    meta?: {
        entity: 'document' | 'tag' | 'special-view';
        id?: number | string;
        isStarred?: boolean;
        isDraft?: boolean;
        deletedAt?: string;
    };
}