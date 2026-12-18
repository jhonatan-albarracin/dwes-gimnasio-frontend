---
version: alpha
name: gimnasio-chill
description: "Diseño chill: limpio, relajante, aesthetic."
colors:
  light:
    background: "#f4f4f5"
    surface: "#ffffff"
    text: "#18181b"
    muted: "#52525b"
    border: "#d4d4d8"
    primary: "#a3e635"
    on-primary: "#18181b"
    header: "#18181b"
    on-header: "#ffffff"
    danger: "#b91c1c"
    success: "#3f6212"
    media: "#27272a"
    muscle-main: "#dc2626"
    muscle-secondary: "#f59e0b"
    muscle-rest: "#d4d4d8"
  dark:
    background: "#09090b"
    surface: "#18181b"
    text: "#f4f4f5"
    muted: "#a1a1aa"
    border: "#3f3f46"
    primary: "#a3e635"
    on-primary: "#18181b"
    header: "#000000"
    on-header: "#ffffff"
    danger: "#fca5a5"
    success: "#bef264"
    media: "#3f3f46"
    muscle-main: "#ef4444"
    muscle-secondary: "#fbbf24"
    muscle-rest: "#52525b"
typography:
  body:
    fontFamily: "system-ui, sans-serif"
  heading:
    fontFamily: "system-ui, sans-serif"
rounded:
  sm: 6px
  md: 10px
  lg: 16px
---

## Overview
Gimnasio chill para recargar fuerza: fondo neutro, mucho aire y un solo color fuerte.

## Colors
- **primary** (lima): solo para la acción principal de cada pantalla.
- **header**: casi negro, para que el logo destaque.
- **muscle-main / muscle-secondary**: rojo y ámbar en el dibujo del cuerpo.

## Typography
Letra del sistema: carga al instante y no llama a servidores de terceros.

## Layout
Una columna centrada y tarjetas en rejilla. Los huecos los pone Tailwind en las vistas.

## Elevation & Depth
Plano: las tarjetas se separan con un borde fino, sin sombras.

## Shapes
Esquinas redondeadas medias.

## Components
- **boton-principal**: fondo `primary`, texto `on-primary`.
- **tarjeta**: fondo `surface`, borde `border`, esquinas `lg`.
- **campo**: fondo `surface`, esquinas `md`.

## Do's and Don'ts
- Sí: un botón principal por pantalla.
- No: texto en color lima sobre fondo claro (no se lee).
