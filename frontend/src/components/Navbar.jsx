import { useState } from "react"

function Navbar({
    vista,
    rol,
    onInicio,
    onRegistrar,
    onMostrarUsuarios,
    onPaquetes,
    onEntregas,
    onIncidentes,
    onTurnos
}) {
    const [menuAbierto, setMenuAbierto] = useState(false)

    const cerrarMenu = () => {
        setMenuAbierto(false)
    }

    const abrirReportes = () => {
        const token = sessionStorage.getItem("token")

        if (!token) {
            alert("No se encontró una sesión activa.")
            return
        }

        const formulario = document.createElement("form")
        formulario.method = "POST"
        formulario.action = "http://localhost/sistema-paqueteria-php/autenticar.php"
        formulario.target = "_blank"

        const campoToken = document.createElement("input")
        campoToken.type = "hidden"
        campoToken.name = "token"
        campoToken.value = token

        formulario.appendChild(campoToken)
        document.body.appendChild(formulario)
        formulario.submit()
        formulario.remove()

        cerrarMenu()
    }

    return (
        <>
        <button
        type="button"
        className={`boton-menu ${menuAbierto ? "boton-menu--abierto" : ""}`}
        onClick={() => setMenuAbierto(!menuAbierto)}
        >
            ☰
        </button>

        <nav className={`navegacion ${menuAbierto ? "menu-abierto" : ""}`}>
            <button
            type="button"
            className={vista === "inicio" ? "activo" : ""}
            onClick={() => {
                onInicio()
                cerrarMenu()
            }}
            >
                🏠 Inicio
            </button>

            {Number(rol) === 1 && (
                <>
                <button
                type="button"
                className={vista === "registrar" ? "activo" : ""}
                onClick={() => {
                    onRegistrar()
                    cerrarMenu()
                }}
                >
                    👤 Registrar usuario
                </button>

                <button
                type="button"
                className={vista === "usuarios" ? "activo" : ""}
                onClick={() => {
                    onMostrarUsuarios()
                    cerrarMenu()
                }}
                >
                    👥 Usuarios registrados
                </button>

                <button
                type="button"
                className={vista === "turno" ? "activo" : ""}
                onClick={() => {
                    onTurnos()
                    cerrarMenu()
                }}
                >
                    🕑 Configuración de turnos
                </button>

                <button
                    type="button"
                    className="enlace-reportes"
                    onClick={abrirReportes}
                    >
                        📊 Reportes de paquetería
                    </button>
                </>
            )}

            <button
            type="button"
            className={vista === "paquetes" ? "activo" : ""}
            onClick={() => {
                onPaquetes()
                cerrarMenu()
            }}
            >
                📦 Paquetes
            </button>

            {(Number(rol) === 1 || Number(rol) === 2) && (
                <>
                <button
                type="button"
                className={vista === "entregas" ? "activo" : ""}
                onClick={() => {
                    onEntregas()
                    cerrarMenu()
                }}
                >
                    📬 Entregas
                </button>

                <button
                type="button"
                className={vista === "incidentes" ? "activo" : ""}
                onClick={() => {
                    onIncidentes()
                    cerrarMenu()
                }}
                >
                    ⚠️ Incidentes
                </button>
                </>
            )}
        </nav>
        </>
    )
}

export default Navbar