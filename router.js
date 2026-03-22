// ============================================
// ROUTER & VIEW RENDERER (ALL 6 PAGES)
// ============================================

function renderCurrentView() {
    // This is now triggered by AppState notify through App.js
    // We already moved the main rendering logic into App.js
    // for a more robust central control.
    App.render();
}

window.renderCurrentView = renderCurrentView;
