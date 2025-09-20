import { MenuOption } from '@/Types';
import { Document, Tag } from '@/Types';
import { renderIcon } from '@/Components/App/Icons'; // You'd need to create this

export const transformDocumentToMenu = (doc: Document): MenuOption => {
    return {
        label: doc.title,
        key: `document-${doc.id}`,
        url: route('documents.show', { document: doc.id }),
        icon: doc.is_folder ? renderIcon('Folder') : renderIcon('Document'),
        type: doc.is_folder ? 'folder' : 'document',
        meta: {
            entity: 'document',
            id: doc.id,
            isStarred: doc.is_starred,
            isDraft: doc.is_draft,
        },
        children: doc.children ? doc.children.map(transformDocumentToMenu) : undefined,
    };
};

export const transformTagToMenu = (tag: Tag): MenuOption => {
    return {
        label: tag.name,
        key: `tag-${tag.id}`,
        url: route('search', { tag: tag.id }),
        icon: renderIcon('Tag'),
        type: 'special-view',
        badge: tag.documents_count,
        meta: {
            entity: 'tag',
            id: tag.id,
        },
    };
};