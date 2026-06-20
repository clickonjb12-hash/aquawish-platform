/**
 * AquaWish Platform - Main Application JavaScript
 */

(function() {
    'use strict';

    /**
     * Application namespace
     */
    window.AquaWish = window.AquaWish || {};

    /**
     * AJAX helper
     */
    AquaWish.ajax = {
        /**
         * Send AJAX request
         */
        send: function(method, url, data, callback) {
            const xhr = new XMLHttpRequest();

            xhr.addEventListener('readystatechange', function() {
                if (xhr.readyState === 4) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        callback(null, response, xhr.status);
                    } catch (e) {
                        callback(e, null, xhr.status);
                    }
                }
            });

            xhr.addEventListener('error', function() {
                callback(new Error('Network error'), null, null);
            });

            xhr.open(method.toUpperCase(), url, true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            if (data) {
                xhr.send(new URLSearchParams(data));
            } else {
                xhr.send();
            }
        },

        /**
         * GET request
         */
        get: function(url, callback) {
            this.send('GET', url, null, callback);
        },

        /**
         * POST request
         */
        post: function(url, data, callback) {
            this.send('POST', url, data, callback);
        },

        /**
         * PUT request
         */
        put: function(url, data, callback) {
            this.send('PUT', url, data, callback);
        },

        /**
         * DELETE request
         */
        delete: function(url, callback) {
            this.send('DELETE', url, null, callback);
        }
    };

    /**
     * Form helper
     */
    AquaWish.form = {
        /**
         * Clear form errors
         */
        clearErrors: function(form) {
            const errorElements = form.querySelectorAll('.error-message');
            errorElements.forEach(el => el.remove());
        },

        /**
         * Show form errors
         */
        showErrors: function(form, errors) {
            this.clearErrors(form);

            Object.keys(errors).forEach(field => {
                const input = form.querySelector(`[name="${field}"]`);
                if (input) {
                    const errorMsg = document.createElement('p');
                    errorMsg.className = 'error-message text-red-600 text-sm mt-1';
                    errorMsg.textContent = errors[field][0];
                    input.parentNode.appendChild(errorMsg);

                    input.classList.add('border-red-600');
                }
            });
        },

        /**
         * Serialize form data
         */
        serialize: function(form) {
            const data = new FormData(form);
            const params = new URLSearchParams(data);
            return Object.fromEntries(params);
        }
    };

    /**
     * Message helper
     */
    AquaWish.message = {
        /**
         * Show success message
         */
        success: function(text) {
            this.show(text, 'success');
        },

        /**
         * Show error message
         */
        error: function(text) {
            this.show(text, 'error');
        },

        /**
         * Show warning message
         */
        warning: function(text) {
            this.show(text, 'warning');
        },

        /**
         * Show info message
         */
        info: function(text) {
            this.show(text, 'info');
        },

        /**
         * Show message
         */
        show: function(text, type = 'info') {
            const alertClass = {
                'success': 'bg-green-100 text-green-700',
                'error': 'bg-red-100 text-red-700',
                'warning': 'bg-yellow-100 text-yellow-700',
                'info': 'bg-blue-100 text-blue-700'
            }[type] || 'bg-blue-100 text-blue-700';

            const alertDiv = document.createElement('div');
            alertDiv.className = `alert ${alertClass} p-4 rounded mb-4`;
            alertDiv.textContent = text;

            const container = document.querySelector('.alert-container') || document.body;
            container.insertBefore(alertDiv, container.firstChild);

            setTimeout(() => alertDiv.remove(), 5000);
        }
    };

    /**
     * Utility functions
     */
    AquaWish.utils = {
        /**
         * Format date
         */
        formatDate: function(date, format = 'YYYY-MM-DD') {
            const d = new Date(date);
            const year = d.getFullYear();
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');

            return format
                .replace('YYYY', year)
                .replace('MM', month)
                .replace('DD', day);
        },

        /**
         * Format currency
         */
        formatCurrency: function(amount, currency = 'TK') {
            return `${currency} ${Number(amount).toFixed(2)}`;
        },

        /**
         * Escape HTML
         */
        escapeHtml: function(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },

        /**
         * Debounce function
         */
        debounce: function(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },

        /**
         * Throttle function
         */
        throttle: function(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    timeout = null;
                    func(...args);
                };
                if (!timeout) {
                    func(...args);
                    timeout = setTimeout(later, wait);
                }
            };
        }
    };

    /**
     * Initialize on document ready
     */
    document.addEventListener('DOMContentLoaded', function() {
        // Add event listeners
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                // Form submission handled by default
            });
        });

        // Close alert messages after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => alert.remove(), 5000);
        });
    });
})();
