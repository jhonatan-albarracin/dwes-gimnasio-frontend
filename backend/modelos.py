"""La forma de los datos que entran y salen de la API."""
from typing import Literal

from pydantic import BaseModel, ConfigDict, Field, field_validator

Tipo = Literal["principal", "secundario"]


class Entrada(BaseModel):
    """Base de todo lo que llega: quita los espacios sobrantes."""
    model_config = ConfigDict(str_strip_whitespace=True)


class Error(BaseModel):
    detail: str


# ---------- Sesión ----------

class Credenciales(BaseModel):
    usuario: str = Field(examples=["ana"])
    password: str = Field(examples=["gimnasio"])


class Usuario(BaseModel):
    id: int
    usuario: str
    nombre: str
    rol: Literal["socio", "admin"]


class Sesion(Usuario):
    token: str


class CambioPassword(BaseModel):
    actual: str
    nueva: str = Field(min_length=8, max_length=100)


# ---------- Ejercicios ----------

class Musculo(BaseModel):
    id: int
    nombre: str = Field(examples=["Pecho"])
    zona_svg: str = Field(examples=["chest"], description="Zona del dibujo que se ilumina")


class MusculoDeEjercicio(Musculo):
    tipo: Tipo


class Ejercicio(BaseModel):
    id: int
    nombre: str = Field(examples=["Press de banca con barra"])
    equipamiento: str = Field(examples=["Barra"])
    instrucciones: str
    imagenes: list[str] = Field(
        examples=[["/media/0025/frame-00.svg"]],
        description="Direcciones relativas a la API. Con más de una, forman una animación.")
    activo: bool
    musculos: list[MusculoDeEjercicio]


class MusculoElegido(BaseModel):
    musculo_id: int = Field(examples=[1])
    tipo: Tipo


class EjercicioEntrada(Entrada):
    nombre: str = Field(min_length=1, max_length=100, examples=["Press inclinado"])
    equipamiento: str = Field(min_length=1, max_length=50, examples=["Mancuernas"])
    instrucciones: str = Field(min_length=1, max_length=1000)
    activo: bool = True
    musculos: list[MusculoElegido]

    @field_validator("musculos")
    @classmethod
    def revisar(cls, v):
        if not any(m.tipo == "principal" for m in v):
            raise ValueError("Marca al menos un músculo principal")
        if len({m.musculo_id for m in v}) != len(v):
            raise ValueError("Hay un músculo repetido")
        return v


# ---------- Rutinas ----------

class EjercicioEnRutinaEntrada(BaseModel):
    ejercicio_id: int = Field(examples=[1])
    series: int = Field(ge=1, le=20, examples=[3])
    repeticiones: int = Field(ge=1, le=200, examples=[10])


class RutinaEntrada(Entrada):
    nombre: str = Field(min_length=1, max_length=80, examples=["Lunes de pierna"])
    ejercicios: list[EjercicioEnRutinaEntrada]

    @field_validator("ejercicios")
    @classmethod
    def sin_repetidos(cls, v):
        if len({e.ejercicio_id for e in v}) != len(v):
            raise ValueError("Un ejercicio no puede estar dos veces en la misma rutina")
        return v


class EjercicioEnRutina(Ejercicio):
    series: int
    repeticiones: int


class Rutina(BaseModel):
    id: int
    nombre: str
    ejercicios: list[EjercicioEnRutina]


# ---------- Gestión de socios (solo admin) ----------

class Socio(Usuario):
    activo: bool
    rutinas: int = Field(description="Cuántas rutinas tiene")


class SocioNuevo(Entrada):
    usuario: str = Field(min_length=3, max_length=30, pattern=r"^[a-z0-9._-]+$", examples=["marta"])
    nombre: str = Field(min_length=1, max_length=100)
    password: str = Field(min_length=8, max_length=100)
    rol: Literal["socio", "admin"] = "socio"


class SocioCambios(Entrada):
    nombre: str = Field(min_length=1, max_length=100)
    rol: Literal["socio", "admin"]
    activo: bool
    password: str | None = Field(default=None, min_length=8, max_length=100,
                                 description="Solo si quieres ponerle una contraseña nueva")


class Resumen(BaseModel):
    socios_activos: int
    ejercicios_activos: int
    rutinas: int
