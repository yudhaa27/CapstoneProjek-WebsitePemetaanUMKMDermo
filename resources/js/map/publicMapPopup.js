export default function createPublicMapPopup(item, showLink) {
    const container = document.createElement('div');
    container.className = showLink ? 'p-1 min-w-[180px] text-slate-800' : 'p-1 max-w-xs text-slate-800';
    const fields = [
        ['span', 'text-[10px] font-bold uppercase tracking-wider text-[#1E5AA8]', item.category],
        ['h4', 'font-bold text-sm text-[#0B2A4A] mt-0.5' + (showLink ? ' leading-tight' : ''), item.name],
        ['p', 'text-xs text-slate-500 mt-1', item.address],
    ];

    for (const [tag, className, text] of fields) {
        const element = document.createElement(tag);
        element.className = className;
        element.textContent = text ?? '';
        container.append(element);
    }

    if (showLink) {
        const link = document.createElement('a');
        link.href = item.detail_url;
        link.className = 'mt-2 inline-flex items-center text-xs font-bold text-[#1E5AA8] hover:underline';
        link.textContent = 'Rincian Usaha →';
        container.append(link);
    }

    return container;
}
