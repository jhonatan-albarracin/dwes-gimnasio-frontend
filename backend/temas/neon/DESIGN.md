---
version: alpha
name: Neón nocturno
description: "Ejemplo que cambia mucho: otra letra, esquinas y cabecera centrada."
colors:
  light:
    background: "#fdf4ff"
    surface: "#ffffff"
    text: "#2e1065"
    muted: "#6b21a8"
    border: "#e9d5ff"
    primary: "#a21caf"
    on-primary: "#ffffff"
    header: "#2e1065"
    on-header: "#f5d0fe"
    danger: "#be123c"
    success: "#047857"
    media: "#3b0764"
    muscle-main: "#db2777"
    muscle-secondary: "#f59e0b"
    muscle-rest: "#e9d5ff"
  dark:
    background: "#12042b"
    surface: "#1e0a45"
    text: "#f5d0fe"
    muted: "#d8b4fe"
    border: "#4c1d95"
    primary: "#e879f9"
    on-primary: "#12042b"
    header: "#0b021c"
    on-header: "#f5d0fe"
    danger: "#fda4af"
    success: "#6ee7b7"
    media: "#2e1065"
    muscle-main: "#f472b6"
    muscle-secondary: "#facc15"
    muscle-rest: "#4c1d95"
typography:
  body:
    fontFamily: "Trebuchet MS, system-ui, sans-serif"
  heading:
    fontFamily: "Georgia, serif"
rounded:
  sm: 0px
  md: 2px
  lg: 4px
---

## Overview
Sala de spinning de noche: morados, rosas y esquinas casi rectas.

## Colors
- **primary**: fucsia para la acción principal.

## Typography
Títulos con serifa, texto en Trebuchet.

## Layout
Como el básico, con el menú centrado.

## Elevation & Depth
Sombra dura de color `primary` en las tarjetas, sin difuminar.

## Shapes
Esquinas casi rectas.

## Components
- **tarjeta**: borde de 2px y sombra `primary`.
- **app-header**: línea inferior `primary`.
- **titulo**: en mayúsculas y separado.

## Do's and Don'ts
- Sí: usar theme.css para mover cosas sin tocar PHP.
