export function getClusterTheme(label) {
    if (!label) return { bg: '#526174', tag: 'C0' };
    const number = /^Klaster\s+(\d+)\b/i.exec(label)?.[1];
    const colors = { 1: '#1E5AA8', 2: '#0B2A4A', 3: '#047857' };
    return { bg: colors[number] ?? '#935416', tag: number ? `C${number}` : 'CK' };
}
