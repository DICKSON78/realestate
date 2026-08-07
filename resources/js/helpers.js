export function formatMoney(amount) {
    const num = Number(amount) || 0;
    if (num >= 1e12) return 'TSh ' + (num / 1e12).toFixed(1).replace(/\.0$/, '') + 'T';
    if (num >= 1e9) return 'TSh ' + (num / 1e9).toFixed(1).replace(/\.0$/, '') + 'B';
    if (num >= 1e8) return 'TSh ' + (num / 1e6).toFixed(0) + 'M';
    if (num >= 1e6) return 'TSh ' + (num / 1e6).toFixed(1).replace(/\.0$/, '') + 'M';
    if (num >= 1e3) return 'TSh ' + (num / 1e3).toFixed(1).replace(/\.0$/, '') + 'K';
    return 'TSh ' + Number(num).toLocaleString();
}

export function formatMoneyExact(amount) {
    const num = Number(amount) || 0;
    return 'TSh ' + Number(num).toLocaleString();
}

export function formatNumber(amount) {
    return Number(amount || 0).toLocaleString('en-US');
}

export function formatMoneyFull(amount) {
    return new Intl.NumberFormat('en-TZ', { style: 'currency', currency: 'TZS', minimumFractionDigits: 0 }).format(amount || 0);
}

export function formatDate(date) {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

export function formatDateTime(date) {
    if (!date) return '-';
    return new Date(date).toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}

export function timeAgo(date) {
    if (!date) return '';
    const now = new Date();
    const d = new Date(date);
    const diff = Math.floor((now - d) / 1000);
    if (diff < 60) return 'just now';
    if (diff < 3600) return `${Math.floor(diff / 60)}m ago`;
    if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`;
    if (diff < 604800) return `${Math.floor(diff / 86400)}d ago`;
    return formatDate(date);
}

export function formatTime(date) {
    if (!date) return '-';
    const d = new Date(date);
    return d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
}

export function statusClass(status) {
    const map = {
        active: 'bg-green-100 text-green-700',
        draft: 'bg-gray-100 text-gray-700',
        completed: 'bg-blue-100 text-blue-700',
        cancelled: 'bg-red-100 text-red-700',
        pending_approval: 'bg-yellow-100 text-yellow-700',
        pending: 'bg-yellow-100 text-yellow-700',
        scheduled: 'bg-blue-100 text-blue-700',
        visited: 'bg-green-100 text-green-700',
        new: 'bg-blue-100 text-blue-700',
        contacted: 'bg-yellow-100 text-yellow-700',
        interested: 'bg-purple-100 text-purple-700',
        qualified: 'bg-green-100 text-green-700',
        site_visit_scheduled: 'bg-indigo-100 text-indigo-700',
        negotiating: 'bg-orange-100 text-orange-700',
        closed_won: 'bg-green-100 text-green-700',
        closed_lost: 'bg-red-100 text-red-700',
        verified: 'bg-green-100 text-green-700',
        unverified: 'bg-yellow-100 text-yellow-700',
        paid: 'bg-green-100 text-green-700',
        overdue: 'bg-red-100 text-red-700',
        available: 'bg-green-100 text-green-700',
        sold: 'bg-blue-100 text-blue-700',
        reserved: 'bg-yellow-100 text-yellow-700',
        open: 'bg-blue-100 text-blue-700',
        in_progress: 'bg-yellow-100 text-yellow-700',
        resolved: 'bg-green-100 text-green-700',
        closed: 'bg-gray-100 text-gray-700',
        inactive: 'bg-gray-100 text-gray-800',
        sent: 'bg-blue-100 text-blue-800',
        accepted: 'bg-green-100 text-green-800',
        rejected: 'bg-red-100 text-red-800',
        expired: 'bg-orange-100 text-orange-800',
        confirmed: 'bg-green-100 text-green-800',
        on_leave: 'bg-yellow-100 text-yellow-800',
    };
    return map[status] || 'bg-gray-100 text-gray-700';
}

export function statusClassDark(status) {
    const map = {
        active: 'bg-green-500/10 text-green-400',
        draft: 'bg-gray-500/10 text-gray-400',
        completed: 'bg-blue-500/10 text-blue-400',
        cancelled: 'bg-red-500/10 text-red-400',
        pending: 'bg-yellow-500/10 text-yellow-400',
        scheduled: 'bg-blue-500/10 text-blue-400',
        visited: 'bg-green-500/10 text-green-400',
        new: 'bg-blue-500/10 text-blue-400',
        contacted: 'bg-yellow-500/10 text-yellow-400',
        interested: 'bg-purple-500/10 text-purple-400',
        qualified: 'bg-green-500/10 text-green-400',
        negotiating: 'bg-orange-500/10 text-orange-400',
        closed_won: 'bg-green-500/10 text-green-400',
        closed_lost: 'bg-red-500/10 text-red-400',
        verified: 'bg-green-500/10 text-green-400',
        unverified: 'bg-yellow-500/10 text-yellow-400',
        paid: 'bg-green-500/10 text-green-400',
        overdue: 'bg-red-500/10 text-red-400',
        available: 'bg-green-500/10 text-green-400',
        sold: 'bg-blue-500/10 text-blue-400',
        reserved: 'bg-yellow-500/10 text-yellow-400',
        open: 'bg-blue-500/10 text-blue-400',
        in_progress: 'bg-yellow-500/10 text-yellow-400',
        resolved: 'bg-green-500/10 text-green-400',
        closed: 'bg-gray-500/10 text-gray-400',
        inactive: 'bg-gray-500/10 text-gray-500',
        sent: 'bg-blue-500/10 text-blue-400',
        accepted: 'bg-green-500/10 text-green-400',
        rejected: 'bg-red-500/10 text-red-400',
        expired: 'bg-orange-500/10 text-orange-400',
        confirmed: 'bg-green-500/10 text-green-400',
        on_leave: 'bg-yellow-500/10 text-yellow-400',
    };
    return map[status] || 'bg-gray-500/10 text-gray-400';
}
