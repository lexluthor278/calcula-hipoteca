<!DOCTYPE html>
<html lang="es" x-data="mortgageApp()" x-init="init()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Hipoteca</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --error: #dc2626;
            --success: #059669;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-700: #374151;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            margin: 0;
            padding: 2rem 1rem;
            color: #1f2937;
            line-height: 1.5;
            text-align: center;
        }
        
        h1, h2, h3, h4, h5, h6 {
            text-align: center;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        h1 {
            text-align: center;
            color: #111827;
            margin-bottom: 2rem;
            font-size: 2rem;
            font-weight: 700;
        }

        .form-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            width: 100%;
            margin-bottom: 1rem;
        }

        .form-full-width {
            grid-column: 1 / -1;
        }

        .card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            height: fit-content;
        }

        .form-group {
            margin-bottom: 1.25rem;
            text-align: left;
        }

        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #374151;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-currency-symbol, .input-percent-symbol {
            position: absolute;
            color: #6b7280;
            pointer-events: none;
            font-size: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2;
        }
        
        .input-currency-symbol {
            left: 0.75rem;
        }
        
        .input-percent-symbol {
            right: 0.75rem;
        }

        .form-input {
            width: 100%;
            padding: 0.625rem 2.25rem 0.625rem 2rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            transition: border-color 0.15s, box-shadow 0.15s;
            box-sizing: border-box;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.625rem 1.25rem;
            font-weight: 500;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            font-size: 0.875rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            background-color: var(--primary-hover);
        }

        .btn-secondary {
            background-color: #f3f4f6;
            color: #374151;
        }

        .btn-secondary:hover {
            background-color: #e5e7eb;
        }

        .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .loading {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 0.5rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .error-message {
            color: var(--error);
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: none;
        }

        .error .error-message {
            display: block;
        }

        .error .form-input {
            border-color: var(--error);
        }

        .prepayment-item {
            display: flex;
            gap: 1rem;
            margin: 0 auto 1rem;
            align-items: flex-end;
            background: white;
            padding: 1rem;
            border-radius: 0.375rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 800px;
        }

        .prepayment-item .form-group {
            margin-bottom: 0;
            flex: 1;
        }

        .prepayment-item .form-group:last-child {
            flex: 0 0 auto;
            display: flex;
            align-items: flex-end;
            padding-bottom: 0.5rem;
        }

        .remove-prepayment {
            background: none;
            border: none;
            color: #6b7280;
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.25rem 0.5rem;
            line-height: 1;
            height: fit-content;
        }

        .remove-prepayment:hover {
            color: #ef4444;
        }
        
        .prepayment-item:last-child {
            margin-bottom: 0;
        }

        .prepayment-input {
            flex: 1;
            min-width: 0;
        }

        .result-card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin: 2rem auto;
            max-width: 1000px;
            width: 100%;
            opacity: 0;
            transform: translateY(1rem);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .result-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-form {
            display: block;
            margin: 1rem auto 2rem;
            padding: 0.5rem 1.5rem;
            background-color: #4f46e5;
            color: white;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.2s;
        }

        .back-to-form:hover {
            background-color: #4338ca;
        }

        .payment-checkbox {
            margin-right: 0.5rem;
            cursor: pointer;
        }

        .paid-row {
            background-color: #f0fdf4 !important;
        }
        
        .prepayment-row {
            background-color: #f0f9ff !important;
        }
        
        .text-green-600 {
            color: #059669;
            font-weight: 600;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .result-item {
            background: #f8fafc;
            padding: 1.25rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .result-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .result-label {
            display: block;
            color: #64748b;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .result-value {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .table-container {
            overflow-x: auto;
            margin-top: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        th, td {
            padding: 0.75rem 1rem;
            text-align: right;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background-color: #f9fafb;
            font-weight: 500;
            color: #4b5563;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        tr:hover {
            background-color: #f9fafb;
        }

        .prepayment-row {
            background-color: #f0fdf4 !important;
        }

        .last-payment-row {
            background-color: #eff6ff !important;
        }

        .no-print {
            display: block;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            
            .result-card {
                box-shadow: none;
                padding: 0;
                opacity: 1;
                transform: none;
            }
            
            body {
                padding: 0;
                font-size: 12px;
            }
            
            .result-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="card no-print" style="width: 100%;" x-show="!showResults">
                <form id="mortgage-form" method="POST" @submit.prevent="calculateMortgage" style="width: 100%;">
                    <div class="form-row">
                        <div class="form-group" :class="{'error': errors.valor_propiedad}">
                            <label for="valor_propiedad" class="form-label">Monto a financiar (USD)</label>
                            <div class="input-group">
                                <span class="input-currency-symbol">$</span>
                                <input 
                                    type="number" 
                                    id="valor_propiedad" 
                                    class="form-input" 
                                    x-model="formData.valor_propiedad" 
                                    @input="validateField('valor_propiedad')"
                                    step="0.01" 
                                    min="0" 
                                    required
                                >
                            </div>
                            <span class="error-message" x-text="errors.valor_propiedad"></span>
                        </div>

                        <div class="form-group" :class="{'error': errors.tasa_interes}">
                            <label for="tasa_interes" class="form-label">Tasa Nominal Anual (TNA)</label>
                            <div class="input-group">
                                <input 
                                    type="number" 
                                    id="tasa_interes" 
                                    class="form-input" 
                                    x-model="formData.tasa_interes" 
                                    @input="validateField('tasa_interes')"
                                    step="0.01" 
                                    min="0" 
                                    required
                                    style="padding-left: 1rem; padding-right: 2rem;"
                                >
                                <span class="input-percent-symbol">%</span>
                            </div>
                            <span class="error-message" x-text="errors.tasa_interes"></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group" :class="{'error': errors.abono_inicial}">
                            <label for="abono_inicial" class="form-label">Adelanto inicial</label>
                            <div class="input-group">
                                <span class="input-currency-symbol">$</span>
                                <input 
                                    type="number" 
                                    id="abono_inicial" 
                                    class="form-input" 
                                    x-model="formData.abono_inicial" 
                                    @input="validateField('abono_inicial')"
                                    step="0.01" 
                                    min="0" 
                                    required
                                >
                            </div>
                            <span class="error-message" x-text="errors.abono_inicial"></span>
                        </div>

                        <div class="form-group" :class="{'error': errors.anos_financiamiento}">
                            <label for="anos_financiamiento" class="form-label">Plazo en años</label>
                            <div class="input-group">
                            <input 
                                type="number" 
                                id="anos_financiamiento" 
                                class="form-input" 
                                x-model="formData.anos_financiamiento" 
                                @input="updateMaxMonths(); validateField('anos_financiamiento')"
                                min="1" 
                                required
                            >
                            </div>
                            <span class="error-message" x-text="errors.anos_financiamiento"></span>
                        </div>
                    </div>

                    <!-- Prepayments form will be shown after calculation -->

                    <div class="form-group" style="margin-top: 1.5rem; text-align: center;" x-show="!showResults">
                        <button type="submit" class="btn btn-primary" :disabled="isLoading" style="width: 100%; max-width: 300px;">
                            <span x-show="isLoading" class="loading"></span>
                            <span x-text="isLoading ? 'Calculando...' : 'Calcular cuotas'"></span>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="result-card" :class="{'visible': showResults}" x-show="showResults">
                <h2>Resultados de la Hipoteca</h2>
                
                <!-- Resumen de Datos Ingresados -->
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.25rem; margin: 1.5rem 0; max-width: 800px; margin-left: auto; margin-right: auto;">
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-top: 1rem;">
                        <div style="background: white; padding: 1rem; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
                            <div style="font-size: 0.875rem; color: #6b7280;">Monto a financiar (USD)</div>
                            <div style="font-weight: 600; color: #1f2937;" x-text="formatCurrency(parseFloat(formData.valor_propiedad) || 0)"></div>
                        </div>
                        <div style="background: white; padding: 1rem; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
                            <div style="font-size: 0.875rem; color: #6b7280;">Tasa Nominal Anual (TNA)</div>
                            <div style="font-weight: 600; color: #1f2937;" x-text="(parseFloat(formData.tasa_interes) || 0).toFixed(2) + '%'"></div>
                        </div>
                        <div style="background: white; padding: 1rem; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
                            <div style="font-size: 0.875rem; color: #6b7280;">Adelanto inicial</div>
                            <div style="font-weight: 600; color: #1f2937;" x-text="formatCurrency(parseFloat(formData.abono_inicial) || 0)"></div>
                        </div>
                        <div style="background: white; padding: 1rem; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
                            <div style="font-size: 0.875rem; color: #6b7280;">Plazo en años</div>
                            <div style="font-weight: 600; color: #1f2937;" x-text="(parseInt(formData.anos_financiamiento) || 0) + ' Años'"></div>
                        </div>
                    </div>
                    <div class="action-buttons" x-show="showResults" style="margin: 1rem 0; text-align: center;">
                        <button class="btn btn-secondary" @click="showResults = false; showForm = true;">
                            ← Volver al formulario
                        </button>
                    </div>
                </div>
                
                <div class="result-grid">
                    <div class="result-item">
                        <span class="result-label">Pago Mensual</span>
                        <span class="result-value" x-text="formatCurrency(monthlyPayment)" style="color: #2563eb; font-weight: 600;"></span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">Total a Pagar</span>
                        <span class="result-value" x-text="formatCurrency(totalToPay)" style="color: #2563eb; font-weight: 600;"></span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">Total de Intereses</span>
                        <span class="result-value" x-text="formatCurrency(totalInterest)" style="color: #dc2626; font-weight: 600;"></span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">Total Pagado</span>
                        <span class="result-value" x-text="formatCurrency(totalPaid)" style="color: #059669; font-weight: 600;"></span>
                    </div>
                </div>

                <div class="prepayments-section" x-show="showResults" style="margin: 2rem 0; text-align: center;">
                    <div id="prepayments-container" x-html="prepaymentsHtml" style="max-width: 800px; margin: 0 auto 1rem; background: #f9fafb; border-radius: 0.5rem; padding: 1rem;"></div>
                    <div style="margin-bottom: 1rem;">
                        <button type="button" class="btn btn-secondary" @click="addPrepayment" style="margin-right: 0.5rem;">
                            + Agregar Adelanto
                        </button>
                        <button type="button" class="btn btn-primary" @click="recalculateWithPrepayments">
                            Recalcular cuotas
                        </button>
                    </div>
                </div>

                <div class="table-container">
                    <h3>Detalle de Pagos</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Pagado</th>
                                <th>Mes</th>
                                <th>Pago</th>
                                <th>Principal</th>
                                <th>Interés</th>
                                <th>Saldo</th>
                                <th>Adelanto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(payment, index) in amortizationTable" :key="index">
                                <tr :class="{ 'paid-row': payment.paid, 'prepayment-row': payment.isPrepayment }">
                                    <td>
                                        <input 
                                            type="checkbox" 
                                            x-model="payment.paid" 
                                            @change="updateTotalPaid"
                                            :disabled="payment.isPrepayment"
                                            :checked="payment.isPrepayment || payment.paid"
                                        >
                                    </td>
                                    <td x-text="payment.month"></td>
                                    <td x-text="formatCurrency(payment.payment)" :class="{ 'text-green-600': payment.isPrepayment }"></td>
                                    <td x-text="formatCurrency(payment.principal)"></td>
                                    <td x-text="formatCurrency(payment.interest)"></td>
                                    <td x-text="formatCurrency(payment.balance)"></td>
                                    <td>
                                        <span x-show="payment.isPrepayment" class="text-green-600">
                                            +<span x-text="formatCurrency(payment.extraPayment)"></span>
                                        </span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('mortgageApp', () => ({
                formData: {
                    valor_propiedad: '<?= isset($_POST['valor_propiedad']) ? htmlspecialchars($_POST['valor_propiedad']) : '' ?>',
                    tasa_interes: '<?= isset($_POST['tasa_interes']) ? htmlspecialchars($_POST['tasa_interes']) : '' ?>',
                    anos_financiamiento: '<?= isset($_POST['anos_financiamiento']) ? htmlspecialchars($_POST['anos_financiamiento']) : '' ?>',
                    abono_inicial: '<?= isset($_POST['abono_inicial']) ? htmlspecialchars($_POST['abono_inicial']) : '' ?>',
                    adelantos: '<?= isset($_POST['adelantos']) ? htmlspecialchars(json_encode($_POST['adelantos'])) : '[]' ?>'
                },
                errors: {},
                isLoading: false,
                showResults: false,
                showForm: true,
                monthlyPayment: 0,
                totalToPay: 0,
                totalInterest: 0,
                totalPaid: 0,
                amortizationTable: [],
                prepayments: [],
                prepaymentsHtml: '',

                init() {
                    const savedData = localStorage.getItem('mortgageFormData');
                    if (savedData) {
                        try {
                            const data = JSON.parse(savedData);
                            this.formData = { ...this.formData, ...data };
                        } catch (e) {
                            console.error('Error loading saved form data:', e);
                        }
                    }
                },

                validateField(field) {
                    this.errors[field] = '';
                    const value = this.formData[field];
                    
                    if (!value && value !== 0) {
                        this.errors[field] = 'Este campo es requerido';
                        return false;
                    }
                    
                    const numValue = parseFloat(value);
                    
                    if (isNaN(numValue)) {
                        this.errors[field] = 'Debe ser un número válido';
                        return false;
                    }
                    
                    if (numValue < 0) {
                        this.errors[field] = 'No puede ser negativo';
                        return false;
                    }
                    
                    if (field === 'abono_inicial' && numValue >= parseFloat(this.formData.valor_propiedad || 0)) {
                        this.errors[field] = 'Debe ser menor al valor de la propiedad';
                        return false;
                    }
                    
                    return true;
                },

                updateMaxMonths() {
                    if (this.formData.anos_financiamiento) {
                        this.maxMonths = parseInt(this.formData.anos_financiamiento) * 12;
                    } else {
                        this.maxMonths = 360; // Default to 30 years if not set
                    }
                },

                addPrepayment() {
                    this.prepayments.push({
                        mes: '',
                        monto: ''
                    });
                    this.updatePrepaymentsHtml();
                },

                removePrepayment(index) {
                    this.prepayments.splice(index, 1);
                    this.updatePrepaymentsHtml();
                },

                updatePrepaymentsHtml() {
                    this.prepaymentsHtml = this.prepayments.map((prepayment, index) => `
                        <div class="form-row prepayment-item">
                            <div class="form-group"">
                                <label class="form-label">Mes</label>
                                <input 
                                    type="number" 
                                    class="form-input" 
                                    x-model="prepayments[${index}].mes"
                                    min="1"
                                    :max="maxMonths"
                                    placeholder="Número de mes"
                                >
                            </div>
                            <div class="form-group">
                                <label class="form-label">Monto</label>
                                <div class="input-group">
                                    <span class="input-currency-symbol">$</span>
                                    <input 
                                        type="number" 
                                        class="form-input" 
                                        x-model="prepayments[${index}].monto"
                                        step="0.01"
                                        min="0"
                                        placeholder="Monto"
                                    >
                                </div>
                            </div>
                            <div class="form-group">
                            <button 
                                type="button" 
                                class="remove-prepayment" 
                                @click="removePrepayment(${index})"
                            >
                                ✕
                            </button>
                            </div>
                        </div>
                    `).join('');
                },

                formatCurrency(amount) {
                    if (amount === undefined || amount === null) return '$0.00';
                    return new Intl.NumberFormat('es-MX', {
                        style: 'currency',
                        currency: 'MXN',
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(amount);
                },

                updateTotalPaid() {
                    // Start with the down payment
                    let total = parseFloat(this.formData.abono_inicial) || 0;
                    
                    // Add all prepayments and mark them as paid
                    this.amortizationTable.forEach(payment => {
                        if (payment.isPrepayment) {
                            total += payment.extraPayment;
                            payment.paid = true;
                        } else if (payment.paid) {
                            total += payment.payment;
                        }
                    });
                    
                    this.totalPaid = total;
                },

                calculateAmortizationTable(principal, monthlyInterestRate, monthlyPayment, loanTerm) {
                    const table = [];
                    let balance = principal;
                    let totalInterest = 0;

                    // Sort prepayments by month
                    const sortedPrepayments = [...this.prepayments]
                        .filter(p => p.mes && p.monto)
                        .sort((a, b) => parseInt(a.mes) - parseInt(b.mes));

                    for (let month = 1; month <= loanTerm; month++) {
                        const interestPayment = balance * monthlyInterestRate;
                        let principalPayment = monthlyPayment - interestPayment;
                        let extraPayment = 0;
                        
                        // Check if there's a prepayment for this month
                        const prepaymentIndex = sortedPrepayments.findIndex(p => parseInt(p.mes) === month);
                        if (prepaymentIndex !== -1) {
                            extraPayment = parseFloat(sortedPrepayments[prepaymentIndex].monto) || 0;
                            // Remove this prepayment since we've processed it
                            sortedPrepayments.splice(prepaymentIndex, 1);
                        }

                        // Adjust principal payment with extra payment
                        principalPayment = Math.min(balance, principalPayment + extraPayment);
                        const totalPayment = principalPayment + interestPayment;
                        const newBalance = balance - principalPayment;
                        
                        totalInterest += interestPayment;

                        table.push({
                            month,
                            payment: totalPayment,
                            principal: principalPayment,
                            interest: interestPayment,
                            balance: Math.max(0, newBalance),
                            isPrepayment: extraPayment > 0,
                            extraPayment,
                            paid: false
                        });

                        balance = newBalance;
                        
                        if (balance <= 0) break;
                    }

                    return { table, totalInterest };
                },

                recalculateWithPrepayments() {
                    this.calculateMortgage(true);
                },
                
                calculateMortgage(skipValidation = false) {
                    // Validate form if not skipping validation (skip when recalculating with prepayments)
                    if (!skipValidation) {
                        const isValid = Object.keys(this.formData).every(field => {
                            if (field === 'adelantos') return true;
                            return this.validateField(field);
                        });

                        if (!isValid) {
                            // Scroll to first error
                            const firstError = document.querySelector('.error');
                            if (firstError) {
                                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                            return false;
                        }
                    }

                    this.isLoading = true;
                    this.showResults = true;
                    this.showForm = false;

                    // Simulate API call with setTimeout
                    setTimeout(() => {
                        try {
                            // Get form values
                            const propertyValue = parseFloat(this.formData.valor_propiedad);
                            const downPayment = parseFloat(this.formData.abono_inicial);
                            const loanAmount = propertyValue - downPayment;
                            const annualInterestRate = parseFloat(this.formData.tasa_interes) / 100;
                            const monthlyInterestRate = annualInterestRate / 12;
                            const loanTermYears = parseInt(this.formData.anos_financiamiento);
                            const loanTerm = loanTermYears * 12;

                            // Calculate monthly payment using the formula: M = P [ i(1 + i)^n ] / [ (1 + i)^n – 1]
                            const monthlyPayment = loanAmount * 
                                (monthlyInterestRate * Math.pow(1 + monthlyInterestRate, loanTerm)) / 
                                (Math.pow(1 + monthlyInterestRate, loanTerm) - 1);

                            const { table, totalInterest } = this.calculateAmortizationTable(loanAmount, monthlyInterestRate, monthlyPayment, loanTerm);
                            
                            // Calculate total to pay (property value + total interest - down payment)
                            const totalToPay = propertyValue + totalInterest - downPayment;
                            
                            // Update component state
                            this.monthlyPayment = monthlyPayment;
                            this.totalInterest = totalInterest;
                            this.totalToPay = totalToPay;
                            this.totalPaid = downPayment; // Start with down payment
                            this.amortizationTable = table;
                            
                            // Update the total paid to include prepayments
                            this.updateTotalPaid();
                            
                            // Show results
                            this.showResults = true;
                            this.showForm = false;
                            
                            // Save form data to localStorage
                            const formDataToSave = { ...this.formData };
                            localStorage.setItem('mortgageFormData', JSON.stringify(formDataToSave));
                            
                            // Scroll to results
                            this.$nextTick(() => {
                                document.querySelector('.result-card')?.scrollIntoView({ behavior: 'smooth' });
                            });

                            // Scroll to results
                            this.$nextTick(() => {
                                document.querySelector('.result-card')?.scrollIntoView({ behavior: 'smooth' });
                            });

                        } catch (error) {
                            console.error('Error calculating mortgage:', error);
                            alert('Ocurrió un error al calcular la hipoteca. Por favor, verifica los datos e inténtalo de nuevo.');
                        } finally {
                            this.isLoading = false;
                        }
                    }, 1000); // Simulate network delay
                }
            }));
        });
    </script>
</body>
</html>
