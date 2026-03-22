// ============================================
// MAIN APPLICATION CONTROLLER (FIXED)
// ============================================

const App = {
    init() {
        console.log('FinSite Pro initialization sequence...');
        AppState.init();
        
        // Subscribe to state changes
        AppState.subscribe(() => this.render());
        
        // First render
        this.render();
        console.log('FinSite Pro operational.');
    },

    render() {
        const appEl = document.getElementById('app');
        if (!appEl) return;

        const page = AppState.currentPage;
        let html = '';

        // SELECTION: High-Level Full Screen Layouts (No Sidebar)
        if (['home', 'signin', 'register', 'super-admin'].includes(page)) {
            if (page === 'home') html = renderLandingPage();
            else if (page === 'signin') html = renderSignIn();
            else if (page === 'register') html = renderRegisterFlow();
            else if (page === 'super-admin') html = renderSuperAdmin();
            
            appEl.innerHTML = html + renderToast();
            return;
        }

        // SELECTION: Website Editor (Special Split Layout)
        if (page === 'editor') {
            renderWebsiteEditor(); 
            return;
        }

        // SELECTION: Standard Tenant Dashboard Layout
        appEl.innerHTML = `
            <div class="dashboard-layout" style="display: grid; grid-template-columns: 280px 1fr; height: 100vh; overflow: hidden; background: #f8fafc;">
                ${renderSidebar()}
                <div id="dashboard-content" style="overflow-y: auto;">
                    ${this.renderActivePage(page)}
                </div>
            </div>
            ${renderToast()}
        `;
    },

    renderActivePage(page) {
        switch (page) {
            case 'dashboard':
            case 'analytics':
                return renderDashboardHome();
            case 'settings':
                return renderSettingsPage();
            case 'media':
                return renderMediaLibrary();
            default:
                return `<div style="padding: 48px;"><h1>Page ${page} coming soon</h1></div>`;
        }
    }
};

window.addEventListener('load', () => App.init());
window.App = App;
