// Clase Equipo (TecnoRent)
class Equipo {

    // Constructor
    constructor(nombre, precioDia) {

        // Atributos públicos
        this.nombre = nombre;

        // Atributos privados (no se deben tocar afuera)
        this._precioDia = precioDia;
        this._estado = "disponible";
        this._total = 0;

    }

    // Método alquilar
    alquilar(dias) {

        // Validación de estado
        if (this._estado !== "disponible") {
            console.log("❌ El equipo ya está alquilado");
            return;
        }

        // Cálculo
        this._total = dias * this._precioDia;

        // Cambio de estado
        this._estado = "alquilado";

        console.log("✅ Equipo alquilado");
        console.log("💰 Total a pagar: $" + this._total);
    }

    // Método devolver
    devolver() {

        if (this._estado !== "alquilado") {
            console.log("❌ El equipo no está alquilado");
            return;
        }

        this._estado = "disponible";

        console.log("📦 Equipo devuelto correctamente");
    }

    // Método ver estado
    verEstado() {
        console.log("Estado actual: " + this._estado);
    }
}


// ----------------------
// PRUEBA DEL SISTEMA
// ----------------------

let equipo1 = new Equipo("Proyector", 1000);

equipo1.verEstado();     // disponible

equipo1.alquilar(3);     // alquila

equipo1.verEstado();     // alquilado

equipo1.alquilar(2);     // error

equipo1.devolver();      // devuelve

equipo1.verEstado();     // disponible