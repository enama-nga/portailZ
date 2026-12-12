document.addEventListener('alpine:init', () => {
    Alpine.data('toastManager', () => ({
        toasts: [],
        init() {
            window.addEventListener('show-toast', (e) => {
                const detail = Array.isArray(e.detail) ? e.detail : [e.detail];
                this.add(detail);
            });
        },

        add(toast) {
            const id = Date.now();
            this.toasts.push({
                id,
                type: toast.type || 'neutral',
                icon: toast.icon || null,
                title: toast.title || null,
                message: toast.message || '',
                duration: toast.duration || 5000,
            });

            setTimeout(() => this.remove(id), toast.duration || 5000);
            },
        remove(id) {
            this.toasts = this.toasts.filter((t) => t.id !== id);        
        }

    }));
});

//Help global Alpine object to be available in the console for debugging
window.toast = {
    success: (message ,title=null) => window.dispatchEvent(new CustomEvent('show-toast', { detail: { type: 'success', icon: 'check', message , title} })),
    error: (message ,title=null) => window.dispatchEvent(new CustomEvent('show-toast', { detail: { type: 'danger', icon: 'exclamation-triangle', message , title} })),
    info: (message ,title=null) => window.dispatchEvent(new CustomEvent('show-toast', { detail: { type: 'info', icon: 'info-circle', message , title} })),
    warning: (message ,title=null) => window.dispatchEvent(new CustomEvent('show-toast', { detail: { type: 'warning', icon: 'exclamation-circle', message , title} })),
    neutral: (message ,title=null) => window.dispatchEvent(new CustomEvent('show-toast', { detail: { type: 'neutral', icon: null, message , title} })),
    
};