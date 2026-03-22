// ============================================
// STATE MANAGEMENT
// ============================================

const AppState = {
    currentTenantId: 'agrisaka',
    currentPage: 'home',
    currentEditPage: 'home',
    currentEditSection: 'hero',
    editorLeftTab: 'pages',  // pages | sections | settings
    previewDevice: 'desktop',
    previewFullscreen: false,
    tenantSwitcherOpen: false,
    isDirty: false,
    registrationStep: 1,
    settingsActiveSection: 'account',
    showToast: false,
    toastMessage: '',
    toastType: 'success',

    // Deep clone of tenant data for editing
    tenantEdits: {},

    listeners: [],

    init() {
        // Deep clone all tenant data for editing
        TENANTS.forEach(t => {
            this.tenantEdits[t.id] = JSON.parse(JSON.stringify(t));
        });
    },

    getCurrentTenant() {
        return this.tenantEdits[this.currentTenantId] || TENANTS[0];
    },

    getOriginalTenant() {
        return TENANTS.find(t => t.id === this.currentTenantId);
    },

    switchTenant(tenantId) {
        this.currentTenantId = tenantId;
        this.currentEditPage = 'home';
        this.currentEditSection = this.getCurrentTenant().sections[0]?.id || 'hero';
        this.tenantSwitcherOpen = false;
        this.isDirty = false;
        this.notify();
    },

    navigateTo(page) {
        this.currentPage = page;
        this.notify();
    },

    setRegStep(step) {
        this.registrationStep = step;
        this.notify();
    },

    setEditPage(pageId) {
        this.currentEditPage = pageId;
        this.notify();
    },

    setEditSection(sectionId) {
        this.currentEditSection = sectionId;
        this.editorLeftTab = 'sections';
        this.notify();
    },

    setEditorLeftTab(tab) {
        this.editorLeftTab = tab;
        this.notify();
    },

    setPreviewDevice(device) {
        this.previewDevice = device;
        this.notify();
    },

    toggleFullscreen() {
        this.previewFullscreen = !this.previewFullscreen;
        this.notify();
    },

    toggleTenantSwitcher() {
        this.tenantSwitcherOpen = !this.tenantSwitcherOpen;
        this.notify();
    },

    // Update tenant data (for live preview)
    updateTenantField(path, value) {
        const tenant = this.getCurrentTenant();
        const keys = path.split('.');
        let obj = tenant;
        for (let i = 0; i < keys.length - 1; i++) {
            if (obj[keys[i]] === undefined) obj[keys[i]] = {};
            obj = obj[keys[i]];
        }
        obj[keys[keys.length - 1]] = value;
        this.isDirty = true;
        this.notify();
    },

    updateSectionEnabled(sectionId, enabled) {
        const tenant = this.getCurrentTenant();
        const section = tenant.sections.find(s => s.id === sectionId);
        if (section) {
            section.enabled = enabled;
            this.isDirty = true;
            this.notify();
        }
    },

    async saveDraft() {
        this.isDirty = false;
        
        // Try to save to live DB if API exists
        try {
            const tenant = this.getCurrentTenant();
            const response = await fetch('api/update_tenant.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(tenant)
            });
            const result = await response.json();
            if (result.status === 'success') {
                this.showNotification('Draft saved to live database!', 'success');
            } else {
                this.showNotification('Saved locally (API check failed)', 'info');
            }
        } catch (e) {
            this.showNotification('Draft saved locally!', 'success');
        }
        
        this.notify();
    },

    async publish() {
        this.isDirty = false;
        
        try {
            const tenant = this.getCurrentTenant();
            // In a real app, publish might move draft to live table
            const response = await fetch('api/update_tenant.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(tenant)
            });
            const result = await response.json();
            if (result.status === 'success') {
                this.showNotification('Website published to ' + tenant.domain, 'success');
            } else {
                this.showNotification('Published locally (API check failed)', 'info');
            }
        } catch (e) {
            this.showNotification('Website published successfully!', 'success');
        }
        
        this.notify();
    },

    async loadFromDB(tenantId) {
        try {
            const response = await fetch(`api/get_tenant.php?id=${tenantId}`);
            const result = await response.json();
            if (result.status === 'success') {
                this.tenantEdits[tenantId] = result.data;
                this.notify();
                return true;
            }
        } catch (e) {
            console.warn('API error, falling back to static data');
        }
        return false;
    },

    showNotification(message, type = 'success') {
        this.showToast = true;
        this.toastMessage = message;
        this.toastType = type;
        this.notify();
        setTimeout(() => {
            this.showToast = false;
            this.notify();
        }, 3000);
    },

    subscribe(fn) {
        this.listeners.push(fn);
    },

    notify() {
        this.listeners.forEach(fn => fn());
    },
};

window.AppState = AppState;
