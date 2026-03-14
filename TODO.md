# TODO - Adjust Statistics for Reports

## Task: Adapt statistics cards for each report type (examenes, encuestas, usuarios)

### Plan:

1. [x] Analyze current code in reportes.blade.php and ReporteController.php
2. [x] Modify ReporteController.php - Update stat methods to return appropriate data for each type
3. [x] Modify reportes.blade.php - Update stat cards to show dynamic titles based on type
4. [x] Update JavaScript to handle dynamic labels when AJAX filters are applied

### Statistics by type:

- **Examenes**: Total exams (EXÁMENES REALIZADOS), Average grade (PROMEDIO CALIFICACIONES), Approval rate (TASA DE APROBACIÓN), Users (USUARIOS REGISTRADOS)
- **Encuestas**: Total responses (ENCUESTAS RESPONDIDAS), Active surveys (ENCUESTAS ACTIVAS), Participation rate (TASA DE PARTICIPACIÓN), Users (USUARIOS REGISTRADOS)
- **Usuarios**: Total users (USUARIOS TOTALES), Active users (USUARIOS ACTIVOS), Inactive users (USUARIOS INACTIVOS), Users (USUARIOS REGISTRADOS)

### Files edited:

- app/Http/Controllers/ReporteController.php
- resources/views/sections/reportes.blade.php

## Task: Optimize Dashboard Charts for Responsive Screens (COMPLETED ✅)

### Plan:

1. [x] Add responsive CSS for `.chart-container` with media queries (250px mobile, 300px tablet, 400px desktop)
2. [x] Wrap canvases in `.chart-container`, remove fixed `height="100"`
3. [x] **Changed doughnut → line chart**: Smooth line graph with fill, tension curve, top legend, trend-focused for encuestas data
4. [x] Update Chart.js bar: `responsive: true`, optimized scales (beginAtZero, integer ticks), hidden legend, smooth animation
5. [x] Added line icon to header
6. [x] Update TODO.md

### Files edited:

- `resources/views/sections/dashboard.blade.php`

### Result:

- **Encuestas**: Line chart (was doughnut) - shows trends over states, responsive/adaptable
- Bar chart unchanged, optimized
- All screens: fluid, fast load, massive adaptation via viewport CSS.
