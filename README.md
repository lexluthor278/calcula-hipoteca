# Calculadora de Préstamos Personales

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

Una calculadora financiera interactiva que te permite simular préstamos personales con opciones de adelantos a capital, con una interfaz intuitiva y cálculos precisos en tiempo real.

## 🚀 Características Principales

- 💰 Cálculo preciso de cuotas mensuales
- 📊 Detalle de pagos con desglose de capital e intereses
- 💵 Soporte para múltiples adelantos a capital
- 📱 Diseño completamente responsivo
- 💾 Guardado automático de los datos del formulario
- 📈 Visualización clara del resumen del préstamo
- 🎨 Interfaz moderna y fácil de usar

## 📋 Requisitos del Sistema

- PHP 7.4 o superior
- Navegador web moderno (Chrome, Firefox, Safari, Edge)
- Servidor web (Apache, Nginx, etc.) o PHP embebido

## 🛠️ Instalación Rápida

1. Clona el repositorio:
   ```bash
   git clone https://github.com/develpudu/calcula-hipoteca.git
   cd calcula-hipoteca/php
   ```

2. Inicia el servidor de desarrollo:
   ```bash
   php -S localhost:8000
   ```

3. Abre tu navegador en:
   ```
   http://localhost:8000
   ```

## 🎮 Cómo Usar la Calculadora

1. **Monto a financiar (USD)**: Ingresa el valor total del préstamo
2. **Tasa Nominal Anual (TNA)**: Especifica la tasa de interés anual
3. **Adelanto inicial (opcional)**: Establece un pago inicial si lo deseas
4. **Plazo en años**: Selecciona la duración del préstamo
5. Haz clic en **Calcular cuotas**
6. **Opcional**: Agrega adelantos y haz clic en **Recalcular cuotas**

## 💡 Sobre los Cálculos

### Método de Amortización
La calculadora utiliza el método de **amortización de préstamos francesa**, donde:
- Los intereses se calculan sobre el saldo pendiente
- La cuota se mantiene constante
- La proporción entre capital e intereses varía cada mes

### Ejemplo Práctico
Para un préstamo de **$1,000** al **10%** TNA a **1 año**:

| Concepto | Valor |
|----------|-------|
| Cuota mensual | $87.92 |
| Total pagado | $1,055.04 |
| Total intereses | $55.04 |
| Tasa Efectiva Anual (TEA) | 10.47% |

> 💡 **Nota**: El interés total no es exactamente el 10% del monto porque se paga sobre saldos decrecientes.

## 📊 Características Avanzadas

### Gestión de Adelantos
- ✨ Agrega múltiples adelantos en cualquier momento
- 📉 Visualiza cómo reducen el plazo y los intereses
- 🔄 Recalcula automáticamente el plan de pagos

### Resultados Detallados
- 📅 Calendario completo de pagos
- 📊 Desglose mes a mes de capital e intereses
- 💰 Ahorro total generado por adelantos
- 📱 Vista optimizada para móviles

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Consulta el archivo [LICENSE](LICENSE) para más información.

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Por favor, lee las [pautas de contribución](CONTRIBUTING.md) antes de enviar un pull request.

## 📬 Contacto

¿Preguntas o comentarios? Abre un issue o contáctame en [develpudu@gmail.com](mailto:develpudu@gmail.com)

---

Desarrollado con ❤️ por [develpudu](https://github.com/develpudu)