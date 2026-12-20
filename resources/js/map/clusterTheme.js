import clusterColors from '../../../config/cluster_colors.json';

// Tailwind classes used by PublicController::cluster():
// bg-[#1E5AA8] bg-[#0B2A4A] bg-[#047857] bg-[#6D28D9] bg-[#BE123C] bg-[#935416] bg-[#526174]

export function getClusterTheme(label) {
    if (!label) return { bg: clusterColors.empty, tag: 'C0' };
    const number = /^Klaster\s+(\d+)\b/i.exec(label)?.[1];
    return {
        bg: clusterColors.clusters[number] ?? clusterColors.fallback,
        tag: number ? `C${number}` : 'CK',
    };
}
