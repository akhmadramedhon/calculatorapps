const CalcApp = {
    currentInput: '0',
    previousInput: '',
    operator: null,
    justCalculated: false,

    refreshScreen(animateMain = false) {
        let displayText = this.currentInput;
        if (this.operator !== null) {
            let secondPart = (this.currentInput === '') ? '' : this.currentInput;
            displayText = `${this.previousInput} ${this.operator} ${secondPart}`;
        }
        CalcUI.updateMainDisplay(displayText, animateMain);
    },

    addNumber(num) {
        if (this.justCalculated) {
            this.currentInput = num;
            this.justCalculated = false;
            CalcUI.updateExpressionDisplay('');
        } else {
            let digitCount = this.currentInput.replace('.', '').length;
            if (digitCount >= 15) return; 

            if (this.currentInput === '0' || this.currentInput === '') this.currentInput = num;
            else this.currentInput += num;
        }
        this.refreshScreen();
    },

    addDecimal() {
        if (this.justCalculated) {
            this.currentInput = '0.';
            this.justCalculated = false;
            CalcUI.updateExpressionDisplay('');
        } else {
            if (this.currentInput.includes('.')) return; 
            this.currentInput += '.';
        }
        this.refreshScreen();
    },

    setOperator(op) {
        if (this.justCalculated) {
            this.justCalculated = false;
            CalcUI.updateExpressionDisplay('');
            if (isNaN(this.currentInput)) this.currentInput = '0';
        } else if (this.operator !== null && this.currentInput === '') {
            this.operator = op;
            this.refreshScreen();
            return;
        }

        if (this.operator === null) {
            this.previousInput = this.currentInput;
        }
        
        this.currentInput = '';
        this.operator = op;
        this.refreshScreen();
    },

    clearAll() {
        let currentExpr = CalcUI.elements.expr.innerText || this.currentInput;
        CalcAPI.saveActivity('clear', 'AC', currentExpr);
        
        this.currentInput = '0';
        this.previousInput = '';
        this.operator = null;
        this.justCalculated = false;
        
        CalcUI.updateExpressionDisplay('');
        this.refreshScreen();
    },

    deleteLast() {
        CalcAPI.saveActivity('delete', 'DEL', this.currentInput);

        if (this.justCalculated) {
            CalcUI.updateExpressionDisplay('');
            this.justCalculated = false;
            if (isNaN(this.currentInput)) {
                this.currentInput = '0';
                this.refreshScreen();
                return; 
            }
        }
        
        if (this.operator !== null && this.currentInput === '') {
            this.operator = null;
            this.currentInput = this.previousInput;
            this.previousInput = '';
        } else {
            this.currentInput = this.currentInput.slice(0, -1) || (this.operator === null ? '0' : '');
        }
        this.refreshScreen();
    },

    async processResult() {
        if (this.operator === null || this.previousInput === '' || this.currentInput === '') return; 

        let expressionString = `${this.previousInput} ${this.operator} ${this.currentInput}`;
        
        const resultData = await CalcAPI.calculate(expressionString, this.operator);

        if (resultData) {
            if (resultData.status === 400) {
                CalcUI.showError(resultData.body.error);
            } else {
                CalcUI.updateExpressionDisplay(`${resultData.body.expression} =`, true);
                
                this.currentInput = resultData.body.result.toString();
                this.operator = null;
                this.previousInput = '';
                this.justCalculated = true; 
                
                this.refreshScreen(true);
            }
        }
    }
};

window.appendNumber = (num) => CalcApp.addNumber(num);
window.appendDecimal = () => CalcApp.addDecimal();
window.appendOperator = (op) => CalcApp.setOperator(op);
window.clearDisplay = () => CalcApp.clearAll();
window.deleteLast = () => CalcApp.deleteLast();
window.calculateResult = () => CalcApp.processResult();