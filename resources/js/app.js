import './bootstrap';
import Alpine from 'alpinejs';

// Initialize Alpine
window.Alpine = Alpine;
Alpine.start();

// Chart.js Default Configuration for Dark Mode
import Chart from 'chart.js/auto';

// Global Chart Defaults
Chart.defaults.color = '#cbd5e1';
Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';
Chart.defaults.scale.grid.color = 'rgba(255, 255, 255, 0.05)';

// Expose Chart to window for inline scripts
window.Chart = Chart;

// Global Utilities
window.formatCurrency = (value, currency = 'IDR') => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: currency,
        minimumFractionDigits: 0
    }).format(value);
};

console.log('Procurement System Initialized');
