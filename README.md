# 🏥 Sistema de Gestión de Consultorio Médico — Grupo 7-8

## Descripción
Aplicación web desarrollada en **Laravel 10** y **Tailwind CSS**, que permite gestionar pacientes, doctores y citas médicas con control de horarios, historial clínico y generación de reportes PDF.

## Módulos
- Pacientes (CRUD + foto + historial médico)
- Doctores (CRUD + horarios)
- Citas (CRUD + diagnóstico y receta)

## Funcionalidades únicas
- Agenda de citas por doctor
- Historial médico de pacientes
- Reporte PDF de citas
- Búsqueda y filtros interactivos (DataTables)

## Instalación
```bash
git clone https://github.com/<tu_usuario>/sistema-consultasMedicas-fesc.git
cd sistema-consultasMedicas-fesc
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
