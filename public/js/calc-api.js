const CalcAPI = {
    async calculate(expressionString, selectedOperator) {
        try {
            const response = await fetch('/api/calculate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ 
                    expression: expressionString,
                    operator: selectedOperator
                })
            });
            const data = await response.json();
            return { status: response.status, body: data };
        } catch (error) {
            console.error('API Calculate Error:', error);
            return null;
        }
    },

    // untuk menyimpan aktivitas AC/DEL
    saveActivity(type, value, currentExpr) {
        fetch('/api/save-activity', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ 
                action_type: type, 
                action_value: value,
                expression: currentExpr ? currentExpr.toString() : '-'
            })
        })
        .then(async response => {
            if (!response.ok) {
                let errData = await response.json();
                console.error("Gagal menyimpan data aktivitas:", errData.error);
            }
        }).catch(err => console.error('Fetch Save Activity gagal:', err));
    }
};