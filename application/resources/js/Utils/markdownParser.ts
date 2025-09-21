import { Marked } from 'marked';
import { markedHighlight } from 'marked-highlight';
import DOMPurify from 'dompurify';
import hljs from 'highlight.js';

const markedInstance = new Marked(
    markedHighlight({
        langPrefix: 'hljs language-',
        highlight(code, lang) {
            const language = hljs.getLanguage(lang) ? lang : 'plaintext';
            return hljs.highlight(code, { language }).value;
        }
    })
);

// We can also apply other options if needed
markedInstance.use({
    gfm: true,
    breaks: true,
});

/**
 * Parses a Markdown string into sanitized HTML using the modern extension API.
 * @param markdown The raw Markdown string to parse.
 * @returns A safe, sanitized HTML string.
 */
export function parseMarkdown(markdown: string | null | undefined): string {
    if (!markdown) {
        return '';
    }

    // Parse the Markdown into raw HTML using our configured instance
    const rawHtml = markedInstance.parse(markdown) as string;

    console.log(rawHtml);
    // Sanitize the HTML to prevent XSS attacks
    const sanitizedHtml = DOMPurify.sanitize(rawHtml);

    return sanitizedHtml;
}