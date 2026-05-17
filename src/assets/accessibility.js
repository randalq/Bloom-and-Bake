/* Member: All Group */


// Accessibility settings for controlling text size

const ACCESSIBILITY_FONT_STORAGE_KEY = 'bloom_bake_font_size';
const ACCESSIBILITY_DEFAULT_SIZE = 16;
const ACCESSIBILITY_MAX_SIZE = 22;
const ACCESSIBILITY_STEP = 2;

// Get saved font size from local storage

function getSavedFontSize() {
    const saved = parseInt(localStorage.getItem(ACCESSIBILITY_FONT_STORAGE_KEY), 10);
    return Number.isNaN(saved) ? ACCESSIBILITY_DEFAULT_SIZE : saved;
}

// Apply font size to the whole website

function applyFontSize(size) {
    document.documentElement.style.fontSize = `${size}px`;
    localStorage.setItem(ACCESSIBILITY_FONT_STORAGE_KEY, size);
}

// Update button states depending on the current font size

function updateWidgetState(size, increaseButton, resetButton) {
    increaseButton.disabled = size >= ACCESSIBILITY_MAX_SIZE;
    resetButton.disabled = size === ACCESSIBILITY_DEFAULT_SIZE;

    increaseButton.style.background = increaseButton.disabled ? '#f4f2ee' : '#ffffff';
    increaseButton.style.color = increaseButton.disabled ? '#b8aea0' : '#44423f';
    increaseButton.style.cursor = increaseButton.disabled ? 'not-allowed' : 'pointer';

    resetButton.style.background = resetButton.disabled ? '#f4f2ee' : '#ffffff';
    resetButton.style.color = resetButton.disabled ? '#b8aea0' : '#44423f';
    resetButton.style.cursor = resetButton.disabled ? 'not-allowed' : 'pointer';
}

// Create reusable buttons for the accessibility widget

function createButton(label, ariaLabel) {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = label;
    button.setAttribute('aria-label', ariaLabel);
    button.style.width = '42px';
    button.style.height = '42px';
    button.style.border = '1px solid rgba(124, 104, 90, 0.22)';
    button.style.borderRadius = '12px';
    button.style.background = '#ffffff';
    button.style.color = '#44423f';
    button.style.fontSize = '1rem';
    button.style.fontWeight = '700';
    button.style.cursor = 'pointer';
    button.style.transition = 'background 0.2s ease, transform 0.15s ease, color 0.2s ease';
    button.style.display = 'flex';
    button.style.alignItems = 'center';
    button.style.justifyContent = 'center';

    button.addEventListener('mouseenter', () => {
        if (!button.disabled) {
            button.style.background = '#f7f2ec';
        }
    });
    button.addEventListener('mouseleave', () => {
        if (!button.disabled) {
            button.style.background = '#ffffff';
            button.style.transform = 'translateY(0)';
        }
    });
    button.addEventListener('mousedown', () => {
        if (!button.disabled) {
            button.style.transform = 'translateY(1px)';
        }
    });
    button.addEventListener('mouseup', () => {
        if (!button.disabled) {
            button.style.transform = 'translateY(0)';
        }
    });

    return button;
}

// Build and display the accessibility widget

function buildAccessibilityWidget() {
    if (document.getElementById('accessibility-widget')) {
        return;
    }

    const widget = document.createElement('div');
    widget.id = 'accessibility-widget';
    widget.style.position = 'fixed';
    widget.style.left = '0';
    widget.style.top = '50%';
    widget.style.transform = 'translateY(-50%)';
    widget.style.zIndex = '9999';
    widget.style.background = '#ffffff';
    widget.style.borderRadius = '0 12px 12px 0';
    widget.style.boxShadow = '2px 4px 12px rgba(0,0,0,0.15)';
    widget.style.padding = '14px 10px';
    widget.style.display = 'flex';
    widget.style.flexDirection = 'column';
    widget.style.alignItems = 'center';
    widget.style.gap = '8px';
    widget.style.pointerEvents = 'auto';

    const label = document.createElement('div');
    label.textContent = 'TEXT SIZE';
    label.style.fontSize = '0.75rem';
    label.style.fontWeight = '700';
    label.style.letterSpacing = '0.09em';
    label.style.color = '#7b685d';
    label.style.textTransform = 'uppercase';
    label.style.textAlign = 'center';
    widget.appendChild(label);

    const increaseButton = createButton('A+', 'Increase text size');
    const resetButton = createButton('A', 'Reset text size');

    const currentSize = getSavedFontSize();
    applyFontSize(currentSize);
    updateWidgetState(currentSize, increaseButton, resetButton);

    increaseButton.addEventListener('click', () => {
        const size = parseInt(getComputedStyle(document.documentElement).fontSize, 10);
        if (size < ACCESSIBILITY_MAX_SIZE) {
            const newSize = Math.min(ACCESSIBILITY_MAX_SIZE, size + ACCESSIBILITY_STEP);
            applyFontSize(newSize);
            updateWidgetState(newSize, increaseButton, resetButton);
        }
    });

    resetButton.addEventListener('click', () => {
        applyFontSize(ACCESSIBILITY_DEFAULT_SIZE);
        updateWidgetState(ACCESSIBILITY_DEFAULT_SIZE, increaseButton, resetButton);
    });

    widget.appendChild(increaseButton);
    widget.appendChild(resetButton);
    document.body.appendChild(widget);
}

window.addEventListener('DOMContentLoaded', buildAccessibilityWidget);
