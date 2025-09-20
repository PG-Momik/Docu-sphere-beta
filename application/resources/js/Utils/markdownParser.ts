// resources/js/Utils/markdownParser.ts
import { marked } from "marked";
import DOMPurify from "dompurify";

/**
 * Convert Markdown string to sanitized HTML
 */
export function markdownToHtml(markdown: string): string {
    const rawHtml = marked(markdown || "");
    return DOMPurify.sanitize(rawHtml);
}

/**
 * Strip Markdown formatting and return plain text
 */
export function markdownToText(markdown: string): string {
    const html = markdownToHtml(markdown);
    return html.replace(/<[^>]*>?/gm, ""); // remove HTML tags
}

/**
 * Convert HTML back to Markdown (basic)
 * - You may extend with turndown or custom logic
 */
export async function htmlToMarkdown(html: string): Promise<string> {
    const TurndownService = (await import("turndown")).default;
    const service = new TurndownService();
    return service.turndown(html);
}
