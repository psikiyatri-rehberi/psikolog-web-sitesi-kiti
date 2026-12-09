// Psikiyatri Rehberi Web Sitesi Kiti · /llms.txt
import { llmsTxt } from '@/lib/psikiyatri-rehberi-site-kiti';
import uzman from '@/data/uzman.json';
import { SAYFALAR } from '@/app/sitemap';

export const dynamic = 'force-static';

export function GET() {
  return new Response(llmsTxt(uzman, SAYFALAR), { headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
}
