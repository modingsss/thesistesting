const fs = require('fs');
const path = require('path');

const registerPath = path.join(__dirname, 'src/pages/Register.vue');
const registerMemberPath = path.join(__dirname, 'src/pages/RegisterMember.vue');
const landingPagePath = path.join(__dirname, 'src/pages/LandingPage.vue');

let landingPage = fs.readFileSync(landingPagePath, 'utf8');

// Extract LandingPage background
const backgroundMatch = landingPage.match(/<div class="pointer-events-none absolute inset-0 overflow-hidden">[\s\S]*?<\/div>\r?\n\s*<\/div>/);
let landingBackground = backgroundMatch ? backgroundMatch[0] : '';

// Replace min-h-screen class and background in Register.vue
function transformFile(filePath, isMember) {
    let content = fs.readFileSync(filePath, 'utf8');

    // Replace outer background
    content = content.replace(
        /<div class="min-h-screen[^>]*>[\s\S]*?<!-- Subtle Grid Background -->[\s\S]*?<\/div>[\s\S]*?<\/div>/,
        `<div class="relative min-h-screen bg-white text-gray-900">\n    ${landingBackground}`
    );

    // Replace header 
    const headerMatch = landingPage.match(/<header class="sticky top-0 z-50 border-b border-gray-200 bg-white\/80 backdrop-blur-xl">[\s\S]*?<\/header>/);
    if (headerMatch) {
        content = content.replace(/<header class="bg-gray-900\/95[^>]*>[\s\S]*?<\/header>/, headerMatch[0]);
    }

    // Colors mapping
    // Dark mode form card
    content = content.replace(/bg-gray-800 rounded-2xl shadow-2xl p-8 border border-gray-700 backdrop-blur-sm/g, 'rounded-2xl border border-gray-200 bg-white/80 backdrop-blur-xl p-8 shadow-xl');

    // LEFT text Platform Message
    content = content.replace(/text-white space-y-8/g, 'text-gray-900 space-y-8');
    content = content.replace(/text-gray-300/g, 'text-gray-600');
    // For LEFT list items SVG
    if (!isMember) {
        content = content.replace(/text-red-500/g, 'text-green-600');
        content = content.replace(/from-red-600 to-red-700/g, 'from-green-600 to-green-700');
        content = content.replace(/from-red-500 to-red-600/g, 'from-green-600 to-green-500');
        content = content.replace(/ring-red-600/g, 'ring-green-500');
        content = content.replace(/border-red-500/g, 'border-red-500'); // Errors still red
        content = content.replace(/shadow-red-600/g, 'shadow-green-600');
    } else {
        content = content.replace(/text-blue-500/g, 'text-blue-600');
        content = content.replace(/from-blue-600 to-blue-700/g, 'from-blue-600 to-blue-700');
        content = content.replace(/from-blue-500 to-blue-600/g, 'from-blue-600 to-blue-500');
        content = content.replace(/ring-blue-600/g, 'ring-blue-500');
        content = content.replace(/shadow-blue-600/g, 'shadow-blue-600');
    }

    // Main titles that had text-white
    content = content.replace(/text-white/g, 'text-gray-900');
    content = content.replace(/text-gray-400/g, 'text-gray-500');
    // Revert error messages back to red text if we accidentally modified them and valid states to green
    content = content.replace(/text-gray-900 font-bold py-4/g, 'text-white font-bold py-4'); // submit buttons
    content = content.replace(/text-gray-900 font-bold py-3/g, 'text-white font-bold py-3'); // submit buttons
    content = content.replace(/text-gray-900 space-y-8/g, 'text-gray-900 space-y-8');
    content = content.replace(/text-red-500/g, 'text-red-600'); // Errors
    content = content.replace(/text-green-500/g, 'text-green-600'); // Success
    // SVGs in buttons
    content = content.replace(/<svg class="w-12 h-12 text-gray-900"/g, '<svg class="w-12 h-12 text-white"');
    content = content.replace(/<svg class="w-10 h-10 text-gray-900"/g, '<svg class="w-10 h-10 text-white"');
    content = content.replace(/<span class="flex items-center justify-center space-x-2">\s*<svg class="animate-spin h-5 w-5 text-gray-900"/g, '<span class="flex items-center justify-center space-x-2">\n                    <svg class="animate-spin h-5 w-5 text-white"');

    // Inputs
    content = content.replace(/bg-gray-700 border-2 border-gray-600/g, 'bg-white border text-sm border-gray-200');
    content = content.replace(/bg-gray-700 border-2/g, 'bg-white border text-sm');
    content = content.replace(/bg-gray-700/g, 'bg-white');
    content = content.replace(/border-gray-600/g, 'border-gray-200');

    // Links and text inside form
    content = content.replace(/text-gray-500 hover:text-gray-900/g, 'text-gray-500 hover:text-gray-700');
    content = content.replace(/bg-gray-500 text-gray-500 font-medium/g, 'bg-white text-gray-500 font-medium');

    // Dividers
    content = content.replace(/border-gray-700/g, 'border-gray-200');

    // Login link
    content = content.replace(/bg-white hover:bg-gray-600 text-gray-900/g, 'bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200');

    // Fix submit button text color since it got replaced
    content = content.replace(/text-gray-900 font-bold py-4 px-4/g, 'text-white font-bold py-4 px-4');
    content = content.replace(/text-gray-900 font-bold py-3 px-4/g, 'text-white font-bold py-3 px-4');

    // Fix OTP modal
    content = content.replace(/bg-gray-900\/80 backdrop-blur-sm/g, 'bg-gray-900/50 backdrop-blur-sm');

    fs.writeFileSync(filePath, content, 'utf8');
}

transformFile(registerPath, false);
transformFile(registerMemberPath, true);

console.log("Transformation complete.");
