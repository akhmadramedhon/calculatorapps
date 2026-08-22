const CalcUI = {
    elements: {
        main: document.getElementById('display-main'),
        expr: document.getElementById('display-expression'),
        error: document.getElementById('error-msg')
    },

    updateMainDisplay(text, animate = false) {
        this.elements.main.innerText = text;

        let charLength = text.length;
        if (charLength > 8) {
            let newSize = Math.max(1.5, 3.5 - ((charLength - 8) * 0.18)); 
            this.elements.main.style.fontSize = `${newSize}rem`;
        } else {
            this.elements.main.style.fontSize = '3.5rem';
        }
        
        if (animate) {
            this.elements.main.classList.remove('anim-pop-in');
            void this.elements.main.offsetWidth; 
            this.elements.main.classList.add('anim-pop-in');
        }
    },

    updateExpressionDisplay(text, animate = false) {
        if (animate) {
            this.elements.expr.classList.remove('anim-slide-up');
            void this.elements.expr.offsetWidth;
            this.elements.expr.classList.add('anim-slide-up');
        }
        this.elements.expr.innerText = text;
    },

    showError(msg) {
        this.elements.error.innerText = msg;
        this.elements.error.classList.remove('d-none');
        setTimeout(() => this.elements.error.classList.add('d-none'), 3000);
    }
};