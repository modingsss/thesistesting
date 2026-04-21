/**
 * CombatPro White Theme Transform Script
 * Transforms all Vue page components to match the CombatPro premium white-theme design system.
 * Only modifies <template> and <style> sections - NEVER touches <script>.
 */
const fs = require('fs');
const path = require('path');

const pagesDir = path.join(__dirname, 'src', 'pages');

// Get all .vue files
const vueFiles = fs.readdirSync(pagesDir).filter(f => f.endsWith('.vue'));

// Class replacement map for template sections
const templateReplacements = [
  // === BACKGROUNDS ===
  [/\bbg-slate-950\/95\b/g, 'bg-white'],
  [/\bbg-slate-950\/75\b/g, 'bg-white/95'],
  [/\bbg-slate-950\/20\b/g, 'bg-gray-50'],
  [/\bbg-slate-950\b/g, 'bg-white'],
  [/\bbg-slate-900\/95\b/g, 'bg-white'],
  [/\bbg-slate-900\b(?!\/)/g, 'bg-white'],
  [/\bbg-white\/5\b/g, 'bg-white'],
  [/\bbg-white\/7\b/g, 'bg-white'],
  [/\bbg-white\/10\b/g, 'bg-gray-50'],
  [/\bbg-black\/70\b/g, 'bg-gray-900/30'],
  [/\bbg-black\/60\b/g, 'bg-gray-900/30'],
  [/\bbg-black\/50\b/g, 'bg-gray-900/30'],
  
  // === BORDERS ===
  [/\bborder-white\/10\b/g, 'border-gray-200'],
  [/\bborder-white\/20\b/g, 'border-gray-200'],
  [/\bborder-white\/5\b/g, 'border-gray-100'],
  
  // === TEXT COLORS (excluding text-white, handled separately) ===
  [/\btext-slate-100\b/g, 'text-gray-900'],
  [/\btext-slate-200\b/g, 'text-gray-700'],
  [/\btext-slate-300\b/g, 'text-gray-500'],
  [/\btext-slate-400\b/g, 'text-gray-400'],
  [/\btext-slate-500\b/g, 'text-gray-400'],
  [/\btext-slate-600\b/g, 'text-gray-500'],
  
  // === RING COLORS ===
  [/\bring-white\/10\b/g, 'ring-gray-200'],
  [/\bring-white\/20\b/g, 'ring-gray-200'],
  
  // === HOVER STATES ===
  [/\bhover:bg-white\/5\b/g, 'hover:bg-red-50'],
  [/\bhover:bg-white\/7\b/g, 'hover:bg-red-50'],
  [/\bhover:bg-white\/10\b/g, 'hover:bg-red-50'],
  [/\bhover:text-white\b/g, 'hover:text-red-600'],
  
  // === BACKDROP / BLUR ===  
  [/\bbackdrop-blur-md\b/g, 'backdrop-blur-md'],
  [/\bbackdrop-blur-sm\b/g, 'backdrop-blur-md'],

  // === DIVIDE COLORS ===
  [/\bdivide-white\/10\b/g, 'divide-gray-100'],
  [/\bdivide-white\/5\b/g, 'divide-gray-100'],

  // === SHADOWS ===
  [/\bshadow-emerald-600\/20\b/g, 'shadow-emerald-600/25'],
  [/\bshadow-blue-600\/20\b/g, 'shadow-blue-600/25'],

  // === FOCUS STATES FOR INPUTS ===
  [/\bfocus:border-purple-500\b/g, 'focus:border-red-400'],
  [/\bfocus:ring-purple-500\b/g, 'focus:ring-red-100'],
  [/\bfocus:ring-1\s+focus:ring-purple-500\b/g, 'focus:ring-4 focus:ring-red-100'],
  
  // === PLACEHOLDER ===
  [/\bplaceholder-slate-500\b/g, 'placeholder-gray-400'],
  [/\bplaceholder-slate-400\b/g, 'placeholder-gray-400'],
  
  // === MISC ===
  [/\bfrom-slate-900\b/g, 'from-white'],
  [/\bto-slate-950\b/g, 'to-white'],
  [/\btext-sky-400\b/g, 'text-red-500'],
  [/\bhover:text-sky-300\b/g, 'hover:text-red-600'],
  [/\bborder-b-2\s+border-sky-500\b/g, 'border-b-2 border-red-500'],
  
  // === BLUE ACCENT → RED (for notification unread) ===
  [/\bbg-blue-500\/10\b/g, 'bg-red-50/50'],
  [/\bbg-blue-500\s+rounded-full\b/g, 'bg-red-500 rounded-full'],
  
  // === USELESS GRADIENTS ===
  [/bg-gradient-to-b from-white to-white/g, 'bg-white'],
  [/bg-gradient-to-r from-white to-white/g, 'bg-white'],
];

// Contextual template fixes (applied after bulk replacements)
const contextualFixes = [
  // Fix: Buttons that should keep white text on colored bg
  // After bulk replace, 'text-white' in gradient buttons may have been changed
  // We need to keep text-white inside colored buttons
  // These are pattern-specific fixes
  
  // Fix active sidebar items - change from gradient red to the CombatPro active style
  [
    /text-white bg-gradient-to-r from-red-600 to-red-700 shadow-lg shadow-red-600\/20/g,
    'bg-red-50 text-red-600 font-bold ring-1 ring-red-100'
  ],
  [
    /text-white bg-gradient-to-r from-red-600 to-red-700 shadow-lg shadow-red-600\/25/g,
    'bg-red-50 text-red-600 font-bold ring-1 ring-red-100'
  ],
  
  // Fix: sidebar inactive items
  [
    /text-slate-300 hover:bg-white\/5 hover:text-white/g,
    'text-gray-500 hover:bg-red-50 hover:text-red-600'
  ],
  
  // Fix: ensure proper card styling
  [
    /bg-white border border-gray-200 rounded-2xl p-6 hover:bg-white transition-all/g,
    'group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-0.5'
  ],

  // Fix dropdown  
  [
    /bg-white\/95 backdrop-blur rounded-2xl border border-gray-200 shadow-2xl/g,
    'rounded-2xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/10'
  ],
];

// The CombatPro scoped style to replace existing styles
const combatProStyle = `<style scoped>
/* ============================================
   CombatPro Premium White-Theme Design System
   ============================================ */

/* Sidebar scrollbar */
nav::-webkit-scrollbar { width: 4px; }
nav::-webkit-scrollbar-track { background: transparent; }
nav::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 2px; }
nav::-webkit-scrollbar-thumb:hover { background: #d1d5db; }

/* Smooth transitions */
a, button { transition: all 0.3s ease; }

/* Card hover micro-interaction */
.group:hover .group-hover\\:opacity-100 { opacity: 1; }

/* Count-up animation */
@keyframes countUp {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Modal backdrop animation */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.fixed.inset-0 { animation: fadeIn 0.25s ease-out; }

/* Fade transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, max-height 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0; max-height: 0;
}
.fade-enter-to, .fade-leave-from {
  opacity: 1; max-height: 500px;
}

/* Loading spinner */
@keyframes spin { to { transform: rotate(360deg); } }
.animate-spin { animation: spin 1s linear infinite; }
</style>`;

function splitVueFile(content) {
  // Find <script> and </script> boundaries
  const scriptStartMatch = content.match(/<script[\s>]/);
  const scriptEndMatch = content.match(/<\/script>/);
  
  if (!scriptStartMatch || !scriptEndMatch) {
    console.warn('Could not find script section');
    return null;
  }
  
  const scriptStartIdx = content.indexOf(scriptStartMatch[0]);
  const scriptEndIdx = content.indexOf('</script>') + '</script>'.length;
  
  // Find <style> section
  const styleStartMatch = content.substring(scriptEndIdx).match(/<style[\s>]/);
  
  let template = content.substring(0, scriptStartIdx);
  let script = content.substring(scriptStartIdx, scriptEndIdx);
  let style = styleStartMatch ? content.substring(scriptEndIdx) : '';
  
  return { template, script, style };
}

function applyTemplateReplacements(template) {
  let result = template;
  
  // Apply bulk replacements
  for (const [pattern, replacement] of templateReplacements) {
    result = result.replace(pattern, replacement);
  }
  
  // Apply contextual fixes
  for (const [pattern, replacement] of contextualFixes) {
    result = result.replace(pattern, replacement);
  }
  
  // Fix: text-white inside colored bg buttons (gradient red, emerald, blue, etc.)
  // We need to preserve text-white when it's inside a button with a colored background
  // The bulk replacement didn't touch text-white, so it should be fine
  
  return result;
}

function fixHeaderSection(template) {
  // Replace dark header pattern with white CombatPro header
  return template
    .replace(
      /bg-white\/95 backdrop-blur-md border-b border-gray-200 sticky top-0 z-30/g,
      'bg-white border-b border-gray-200 shadow-sm sticky top-0 z-30'
    )
    .replace(
      /bg-white backdrop-blur-md border-b border-gray-200 sticky top-0 z-30/g,
      'bg-white border-b border-gray-200 shadow-sm sticky top-0 z-30'
    );
}

function fixStatCards(template) {
  // Enhance stat card icon containers
  return template
    .replace(/w-12 h-12 bg-blue-500\/15 rounded-2xl/g, 'grid h-12 w-12 place-items-center rounded-xl bg-blue-50 ring-1 ring-blue-100')
    .replace(/w-12 h-12 bg-emerald-500\/15 rounded-2xl/g, 'grid h-12 w-12 place-items-center rounded-xl bg-emerald-50 ring-1 ring-emerald-100')
    .replace(/w-12 h-12 bg-purple-500\/15 rounded-2xl/g, 'grid h-12 w-12 place-items-center rounded-xl bg-purple-50 ring-1 ring-purple-100')
    .replace(/w-12 h-12 bg-amber-500\/15 rounded-2xl/g, 'grid h-12 w-12 place-items-center rounded-xl bg-amber-50 ring-1 ring-amber-100')
    .replace(/w-12 h-12 bg-red-500\/15 rounded-2xl/g, 'grid h-12 w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100')
    // Fix stat card icon text colors for light bg
    .replace(/text-blue-300/g, 'text-blue-600')
    .replace(/text-emerald-300/g, 'text-emerald-600')
    .replace(/text-purple-300/g, 'text-purple-600')
    .replace(/text-amber-300/g, 'text-amber-600')
    .replace(/text-red-300/g, 'text-red-600')
    // Fix ring colors for stat card icons
    .replace(/ring-blue-400\/20/g, 'ring-blue-100')
    .replace(/ring-emerald-400\/20/g, 'ring-emerald-100')
    .replace(/ring-purple-400\/20/g, 'ring-purple-100')
    .replace(/ring-amber-400\/20/g, 'ring-amber-100')
    .replace(/ring-red-400\/20/g, 'ring-red-100')
    // Fix change percentages
    .replace(/text-emerald-400/g, 'text-emerald-600')
    .replace(/text-red-400/g, 'text-red-600');
}

function fixBadgesAndPills(template) {
  return template
    .replace(/bg-blue-500\/15 text-blue-300 ring-1 ring-blue-400\/20/g, 'bg-blue-50 text-blue-600 ring-1 ring-blue-100')
    .replace(/bg-emerald-500\/15 text-emerald-300 ring-1 ring-emerald-400\/20/g, 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100')
    .replace(/bg-amber-500\/15 text-amber-300 ring-1 ring-amber-400\/20/g, 'bg-amber-50 text-amber-600 ring-1 ring-amber-100')
    .replace(/bg-purple-500\/15 text-purple-300 ring-1 ring-purple-400\/20/g, 'bg-purple-50 text-purple-600 ring-1 ring-purple-100')
    .replace(/bg-red-500\/15 text-red-300 ring-1 ring-red-400\/20/g, 'bg-red-50 text-red-600 ring-1 ring-red-100')
    .replace(/bg-orange-500\/20/g, 'bg-orange-50')
    .replace(/border-orange-400\/30/g, 'border-orange-200')
    .replace(/text-orange-300/g, 'text-orange-600')
    .replace(/bg-yellow-500\/20/g, 'bg-yellow-50')
    .replace(/border-yellow-400\/30/g, 'border-yellow-200')
    .replace(/text-yellow-300/g, 'text-yellow-600')
    .replace(/bg-emerald-500\/20/g, 'bg-emerald-50')
    .replace(/border-emerald-400\/30/g, 'border-emerald-200')
    .replace(/bg-red-500\/20/g, 'bg-red-50')
    .replace(/border-red-400\/30/g, 'border-red-200')
    .replace(/bg-blue-500\/20/g, 'bg-blue-50')
    .replace(/border-blue-400\/30/g, 'border-blue-200')
    .replace(/text-blue-400/g, 'text-blue-600')
    .replace(/bg-purple-500\/20/g, 'bg-purple-50')
    .replace(/border-purple-400\/30/g, 'border-purple-200')
    .replace(/text-purple-400/g, 'text-purple-600');
}

function fixModals(template) {
  return template
    .replace(
      /bg-gradient-to-b from-white to-white rounded-2xl shadow-2xl/g,
      'rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20'
    )
    .replace(
      /bg-gradient-to-r from-emerald-600 to-teal-600 px-8 py-6 rounded-t-2xl/g,
      'h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600'
    );
}

function fixDSSInsights(template) {
  return template
    .replace(/bg-red-500\/8/g, 'bg-red-50')
    .replace(/border-red-500\/20/g, 'border-red-200')
    .replace(/bg-amber-500\/8/g, 'bg-amber-50')
    .replace(/border-amber-500\/20/g, 'border-amber-200')
    .replace(/bg-emerald-500\/8/g, 'bg-emerald-50')
    .replace(/border-emerald-500\/20/g, 'border-emerald-200')
    .replace(/bg-blue-500\/8/g, 'bg-blue-50')
    .replace(/border-blue-500\/20/g, 'border-blue-200')
    .replace(/text-amber-400/g, 'text-amber-600')
    .replace(/text-red-400/g, 'text-red-600');
}

function fixTables(template) {
  return template
    .replace(
      /text-xs uppercase text-gray-400 border-b border-gray-200/g,
      'bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100'
    );
}

function fixInputsGlobally(template) {
  return template
    .replace(
      /bg-white border border-gray-200 rounded-xl px-4 py-2 text-gray-900/g,
      'rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm'
    )
    .replace(
      /focus:outline-none focus:border-red-400/g,
      'outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100'
    )
    .replace(
      /focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/g,
      'outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100'
    )
    .replace(
      /focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/g,
      'outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100'
    )
    .replace(
      /focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500/g,
      'outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100'
    );
}

function fixUserAvatarBubble(template) {
  return template
    .replace(
      /w-10 h-10 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center ring-2 ring-gray-200/g,
      'h-10 w-10 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center ring-2 ring-red-100'
    );
}

function fixMainContentArea(template) {
  // Fix main content wrapper
  return template
    .replace(/flex-1 ml-60 relative z-10/g, 'flex-1 ml-64')
    .replace(/flex-1 ml-60 relative/g, 'flex-1 ml-64');
}

function fixSidebarWidth(template) {
  return template
    .replace(/w-60 bg-white/g, 'w-64 bg-white');
}

/**
 * Intelligently handle text-white:
 * - Keep text-white on colored backgrounds (bg-red-*, bg-emerald-*, bg-gradient-*, bg-blue-*, etc.)
 * - Keep text-white on child elements whose parent (within 5 lines above) has a colored bg
 * - Replace text-white with text-gray-900 in content areas (headings, labels, etc.)
 */
function fixTextWhite(template) {
  const coloredBgOnLine = /\b(bg-red-[5-9]\d{2}|bg-emerald-[5-9]\d{2}|bg-blue-[5-9]\d{2}|bg-green-[5-9]\d{2}|bg-purple-[5-9]\d{2}|bg-amber-[5-9]\d{2}|bg-orange-[5-9]\d{2}|bg-teal-[5-9]\d{2}|bg-indigo-[5-9]\d{2}|bg-sky-[5-9]\d{2}|bg-gray-[89]\d{2}|from-red-[5-9]\d{2}|from-emerald-[5-9]\d{2}|from-blue-[5-9]\d{2}|from-green-[5-9]\d{2})/;
  
  const coloredBgOpening = /\b(bg-red-[5-9]\d{2}|bg-emerald-[5-9]\d{2}|bg-blue-[5-9]\d{2}|bg-green-[5-9]\d{2}|bg-purple-[5-9]\d{2}|bg-amber-[5-9]\d{2}|bg-orange-[5-9]\d{2}|bg-teal-[5-9]\d{2}|bg-indigo-[5-9]\d{2}|bg-sky-[5-9]\d{2}|bg-gray-[89]\d{2}|from-red-[5-9]\d{2} (via|to)-|bg-gradient-to-[rb]r? from-red-[5-9])/;

  // STEP 1: Convert ALL text-white → text-gray-900 and text-white/NN → text-gray-900/NN
  let result = template.replace(/\btext-white\b(?!\/)/g, 'text-gray-900');
  result = result.replace(/\btext-white\/(\d+)\b/g, 'text-gray-900/$1');
  
  // STEP 2: Restore text-white on lines that have a colored bg ON THE SAME LINE
  const lines = result.split('\n');
  const restored = lines.map((line, idx) => {
    // Restore on same line if it has colored bg
    if (coloredBgOnLine.test(line) && line.includes('text-gray-900')) {
      line = line.replace(/\btext-gray-900\b/g, 'text-white');
      line = line.replace(/\btext-gray-900\/(\d+)\b/g, 'text-white/$1');
    }
    
    // Restore SVGs that are direct children of colored bg containers (1-3 lines after opening)  
    if (/^\s*<svg\b/.test(line) && line.includes('text-gray-900')) {
      for (let i = idx - 1; i >= Math.max(0, idx - 3); i--) {
        if (coloredBgOnLine.test(lines[i]) && /<[a-z]/.test(lines[i].trim())) {
          line = line.replace(/\btext-gray-900\b/, 'text-white');
          break;
        }
        // Stop looking if we hit a closing tag
        if (lines[i].trim().startsWith('</')) break;
      }
    }
    
    return line;
  });
  
  return restored.join('\n');
}

/**
 * Stack-based pass: restore text-white inside colored containers for deeply nested elements.
 * Tracks open/close tags and runs a state machine to know when we're inside a colored bg.
 */
function fixTextWhiteDeepNested(template) {
  // Only match ACTUAL colored backgrounds (not semi-transparent overlays like bg-gray-900/30)
  const coloredBgOnLine = /\b(bg-red-[5-9]\d{2}|bg-emerald-[5-9]\d{2}|bg-blue-[5-9]\d{2}|bg-green-[5-9]\d{2}|bg-purple-[5-9]\d{2}|bg-amber-[5-9]\d{2}|bg-orange-[5-9]\d{2}|bg-teal-[5-9]\d{2}|bg-indigo-[5-9]\d{2}|bg-sky-[5-9]\d{2}|from-red-[5-9]\d{2}|from-emerald-[5-9]\d{2})/;
  const whiteBgOnLine = /\b(bg-white|bg-gray-50)\b/;
  
  const lines = template.split('\n');
  // Stack entries: { isColored: bool, isWhite: bool }
  let tagStack = [];
  
  function getColoredDepth() {
    // Count how deep we are in colored containers, minus any white container overrides
    let depth = 0;
    for (const entry of tagStack) {
      if (entry.isColored) depth++;
      if (entry.isWhite && depth > 0) depth = 0; // White container resets colored context
    }
    return depth;
  }
  
  const result = lines.map(line => {
    const trimmed = line.trim();
    
    // Track self-closing tags like <br />, <img />, <input />
    const isSelfClosing = /\/>\s*$/.test(trimmed) && !trimmed.startsWith('</');
    
    // Check if line has BOTH opening and closing of same tag type (e.g., <span>...</span>)
    const isInlineComplete = /^<([a-z][a-z0-9]*)\b[^>]*>.*<\/\1>\s*$/i.test(trimmed);
    
    // Track closing tags
    const closingMatch = trimmed.match(/^<\/([a-z][a-z0-9]*)/i);
    if (closingMatch && !isInlineComplete && tagStack.length > 0) {
      tagStack.pop();
    }
    
    // Track opening tags (not self-closing, not closing, not inline-complete)
    const openingMatch = trimmed.match(/^<([a-z][a-z0-9]*)/i);
    if (openingMatch && !closingMatch && !isSelfClosing && !isInlineComplete) {
      tagStack.push({
        isColored: coloredBgOnLine.test(line),
        isWhite: whiteBgOnLine.test(line)
      });
    }
    
    // If we're inside a colored container (and not overridden by white), restore text-white
    const depth = getColoredDepth();
    if (depth > 0 && line.includes('text-gray-900')) {
      line = line.replace(/\btext-gray-900\b/g, 'text-white');
      line = line.replace(/\btext-gray-900\/(\d+)\b/g, 'text-white/$1');
    }
    
    return line;
  });
  
  return result.join('\n');
}

/**
 * Fix hover:bg-white (should be hover:bg-red-50 in sidebar nav items)
 */
function fixHoverBgWhite(template) {
  return template.replace(/\bhover:bg-white\b/g, 'hover:bg-red-50');
}

/**
 * Normalize sidebar nav item classes to consistent CombatPro style
 */
function fixSidebarNavConsistency(template) {
  // Fix remaining old-style nav items
  return template
    .replace(
      /w-full flex items-center space-x-3 px-4 py-2\.5 rounded-xl font-medium transition-all text-sm/g,
      'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300'
    )
    .replace(
      /w-full flex items-center space-x-3 px-4 py-2\.5 rounded-xl text-gray-500/g,
      'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-gray-500'
    )
    .replace(
      /text-gray-500 hover:bg-white hover:text-red-600/g,
      'text-gray-500 font-semibold hover:bg-red-50 hover:text-red-600'
    );
}

/**
 * Fix modal overlay backgrounds and gradient modal headers
 */
function fixModals(template) {
  return template
    // Fix overlay: bg-black/40 → bg-gray-900/30
    .replace(/bg-black\/40\b/g, 'bg-gray-900/30')
    // Fix modal gradient headers → CombatPro style (red stripe + white content)
    .replace(
      /bg-gradient-to-r from-emerald-600 to-teal-600 px-8 py-6 rounded-t-2xl/g,
      'relative bg-white px-8 py-6 rounded-t-2xl border-b border-gray-200'
    )
    .replace(
      /bg-gradient-to-r from-emerald-600 to-emerald-700/g,
      'bg-red-600 hover:bg-red-700'
    )
    // Fix emerald submit buttons in modals to red CombatPro
    .replace(
      /hover:shadow-lg hover:shadow-emerald-500\/50/g,
      'hover:shadow-lg hover:shadow-red-500/25'
    )
    // Fix text colors in modal headers that were emerald
    .replace(/text-emerald-100/g, 'text-gray-500');
}

function processFile(filePath) {
  const content = fs.readFileSync(filePath, 'utf-8');
  const parts = splitVueFile(content);
  
  if (!parts) {
    console.warn(`Skipping ${path.basename(filePath)}: could not parse sections`);
    return;
  }
  
  let { template, script, style } = parts;
  
  // Apply all template transformations
  template = applyTemplateReplacements(template);
  template = fixHeaderSection(template);
  template = fixStatCards(template);
  template = fixBadgesAndPills(template);
  template = fixDSSInsights(template);
  template = fixTables(template);
  template = fixInputsGlobally(template);
  template = fixUserAvatarBubble(template);
  template = fixMainContentArea(template);
  template = fixSidebarWidth(template);
  template = fixTextWhite(template);
  template = fixTextWhiteDeepNested(template);
  template = fixHoverBgWhite(template);
  template = fixSidebarNavConsistency(template);
  template = fixModals(template);
  
  // Replace style section with CombatPro design system
  const newContent = template + script + '\n\n' + combatProStyle;
  
  fs.writeFileSync(filePath, newContent, 'utf-8');
  console.log(`✓ Transformed: ${path.basename(filePath)}`);
}

// Process all Vue files
console.log('🎨 CombatPro White-Theme Transform');
console.log('===================================');
console.log(`Found ${vueFiles.length} page files\n`);

for (const file of vueFiles) {
  const filePath = path.join(pagesDir, file);
  try {
    processFile(filePath);
  } catch (err) {
    console.error(`✗ Error processing ${file}:`, err.message);
  }
}

console.log('\n✅ Transform complete!');
