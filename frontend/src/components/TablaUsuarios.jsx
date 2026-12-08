import { useState } from "react";

// Componente encargado de mostrar y buscar usuarios registrados.
function TablaUsuarios({ usuarios, onEditar, onEliminar }) {
    const [busqueda, setBusqueda] = useState("");

    const usuariosFiltrados = usuarios.filter((usuario) =>
    [
        usuario.usuaNombre,
        usuario.usuaCedula,
        usuario.usuaTelefono,
        usuario.usuaCorreo,
        usuario.usuaApartamento,
        usuario.idRol
    ]
    .filter(Boolean)
    .some((dato) =>
        dato.toString().toLowerCase().includes(busqueda.toLowerCase())
    )
    );

    return (
        <div className="tabla-contenedor-usuarios">

            {/* Buscador de usuarios */}
            <div className="buscador-usuarios">
                <input
                type="search"
                placeholder="Buscar por nombre, cédula, teléfono, correo o apartamento..."
                value={busqueda}
                onChange={(e) => setBusqueda(e.target.value)}
                />
            </div>

            <div className="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Cédula</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Apartamento</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        {usuariosFiltrados.length === 0 ? (
                            <tr>
                                <td colSpan="8">
                                    {busqueda.trim() !== ""
                                    ? "No se encontraron usuarios con esa búsqueda."
                                    : "No hay usuarios registrados."}
                                </td>
                            </tr>
                        ) : (
                            usuariosFiltrados.map((usuario) => (
                                <tr key={usuario.idUsuario}>
                                    <td>{usuario.idUsuario}</td>
                                    <td>{usuario.usuaNombre}</td>
                                    <td>{usuario.usuaCedula}</td>
                                    <td>{usuario.usuaTelefono}</td>
                                    <td>{usuario.usuaCorreo}</td>
                                    <td>{usuario.usuaApartamento}</td>
                                    <td>{usuario.idRol}</td>

                                    <td>
                                        <button
                                        type="button"
                                        onClick={() => onEditar(usuario)}
                                        >
                                            Editar
                                        </button>

                                        <button
                                        type="button"
                                        onClick={() => onEliminar(usuario)}
                                        >
                                            Eliminar
                                        </button>
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

export default TablaUsuarios;