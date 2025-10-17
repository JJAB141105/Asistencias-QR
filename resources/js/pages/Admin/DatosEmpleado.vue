<script setup>
import { usePage, router } from '@inertiajs/vue3'
import axios from 'axios'
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeUnmount } from 'vue';

const { props } = usePage()

const fotoKey = ref(Date.now())

//usuario
const user = props.auth?.user

//datos
const empleado = props.empleado
const supervisor = props.supervisor
const asistencias = ref(props.asistencias)
const entradas = props.entradas
const salidas = props.salidas
const reposoActivo = props.reposoActivo
const reposoDetalle = props.reposoDetalle

//recarga
const recargaTotales = () => {
  axios.get(`/admin/empleados/${empleado.id}/datos/recarga`).then(res => {
    empleado.value = res.data.empleado
    supervisor.value = res.data.supervisor
    asistencias.value = res.data.asistencias
    entradas.value = res.data.entradas
    salidas.value = res.data.salidas
    reposoActivo.value = res.data.reposoActivo
    reposoDetalle.value = res.data.reposoDetalle
  })
}

const goToPage = (url) => {
  if (url) {
    router.visit(url)
  }
}

//menu
const sideMenu = ref(null)
const menuBtn = ref(null)
const closeBtn = ref(null)

//Escanear QR
const escanearQR = () => {
  router.visit('/admin/escaner')
}

//Editar empleados
const editarEmpleado = (id) => {
  router.visit(`/admin/empleados/${id}/editar`)
}

//Enviar QR
const enviarQR = () => {
  router.post(`/admin/empleados/${empleado.id}/qr/enviar`, {}, {
    onSuccess: () => alert('QR enviado al correo del empleado.'),
    onError: () => alert('No se pudo enviar el QR.')
  })
}

//eliminar empleados
const eliminarEmpleado = (empleado) => {
  const mensaje = `¿Desea eliminar a '${empleado.nombre} ${empleado.apellido} ${empleado.cedula}'?`
  if (confirm(mensaje)) {
    router.delete(`/admin/empleados/${empleado.id}`, {
      onSuccess: () => {
        alert(`Empleado '${empleado.nombre} ${empleado.apellido}' eliminado correctamente.`)
      },
      onError: () => {
        alert('Error al eliminar el empleado.')
      }
    })
  }
}

let intervalId

const estaEnPrimeraPagina = () => asistencias.value.current_page === 1

onMounted(() => {
  //mostrar barra lateral
  menuBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.add('show-menu')
  })

  //cerrar barra lateral
  closeBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.remove('show-menu')
  })

  if(props.success){
    alert(props.success)
  }

  intervalId = setInterval(() => {
    if(estaEnPrimeraPagina) {
      recargaTotales()
    }
  }, 5000)

})

onBeforeUnmount(() => {
  clearInterval(intervalId)
})

const cerrar_sesion = () => {
  router.visit('/login')

}
</script>

<template>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">
<div class="body">
    <aside ref="sideMenu">
      <div class="top">
        <div class="logo">
          <img src="/img/logo-.png" alt="logo">
          <h2>Asistencia <span class="danger">QR</span></h2>
        </div>
        <div class="close"  ref="closeBtn">
          <span class="material-icons">close</span>
        </div>
      </div>
      <div class="sidebar">
        <Link href="/admin/dashboard" class="links" >
          <span class="material-icons">grid_view</span>
          <h3>Panel</h3>
        </Link>
        <Link href="/admin/escaner" class="links">
          <span class="material-icons">qr_code_scanner</span>
          <h3>Escanear QR</h3>
        </Link>
        <Link href="/admin/empleados" class="links active">
          <span class="material-icons">groups</span>
          <h3>Empleados</h3>
        </Link>
        <Link href="/admin/exportar" class="links">
          <span class="material-icons">description</span>
          <h3>Exportar</h3>
        </Link>
        <Link href="/admin/reposos" class="links">
          <span class="material-icons">medical_services</span>
          <h3>Reposos</h3>
        </Link>
        <Link href="/admin/asistencias" class="links" >
          <span class="material-icons">assignment</span>
          <h3>Asistencias</h3>
        </Link>
        <Link href="/admin/supervisores" class="links">
          <span class="material-icons">supervisor_account</span>
          <h3>Supervisores</h3>
        </Link>
        <Link href="/admin/configuracion" class="links">
          <span class="material-icons">settings</span>
          <h3>Configuracion</h3>
        </Link>
        <Link class="links" @click="cerrar_sesion">
          <span class="material-icons">logout</span>
          <h3>Cerrar Sesion</h3>
        </Link>
      </div>
    </aside>

    <main>
      <div class="right">
        <div class="top">
          <button ref="menuBtn">
            <span class="material-icons">menu</span>
          </button>
          <div class="recargar" @click="recargaTotales">
            <span class="material-icons">refresh</span>
          </div>
          <div class="profile">
            <div class="info">
              <p>Hey, <b>{{ user.name }}</b></p>
              <small class="text-muted">{{ user.role }}</small>
            </div>
            <div class="profile-photo">
              <img
                :src="`/img/foto_perfil/${user.name}.jpg?${fotoKey}`"
                alt="Perfil"
                @error="e => e.target.src = '/img/foto_perfil/Desconocido.jpg'"
              >
            </div>
          </div>
        </div>
        <!-- FIN DE ACTUALIZACIONES RECIENTES -->
        <div class="sales">
          <div class="item">
            <div class="datos opciones">
              <div class="links" @click="escanearQR()">
                <h3>Escanear QR</h3>
                <span class="material-icons">qr_code_scanner</span>
              </div>
              <div class="links" @click="editarEmpleado(empleado.id)">
                <h3>Modificar</h3>
                <span class="material-icons">edit</span>
              </div>
              <div class="links" @click="enviarQR()">
                <h3>Envia QR</h3>
                <span class="material-icons">mail</span>
              </div>
              <div class="links-delete" @click="eliminarEmpleado(empleado)">
                <h3>Eliminar</h3>
                <span class="material-icons">delete</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="asis_rec">
        <div class="datos">
          <h2>Datos</h2>
          <div class="listaDatos">
            <div class="dato-img">
              <img :src="`/storage/${empleado.qr_path}`" alt="QR Code" style="height: 6rem; width: 6rem;" />
            </div>
            <div class="dato-info">
              <div class="dato">
                <h3>Nombre: </h3>
                <h3 class="primary">{{ empleado.nombre }}</h3>
              </div>
              <div class="dato">
                <h3>Apellido: </h3>
                <h3 class="primary">{{ empleado.apellido }}</h3>
              </div>
            </div>
            <div class="dato">
              <h3>Cedula: </h3>
              <h3 class="primary">{{ empleado.cedula }}</h3>
            </div>
            <div class="dato">
              <h3>Telefono: </h3>
              <h3 class="primary">{{ empleado.telefono }}</h3>
            </div>
            <div class="dato">
              <h3>Correo: </h3>
              <h3 class="primary">{{ empleado.correo }}</h3>
            </div>
            <div class="dato">
              <h3>Supervisor: </h3>
              <h3 class="primary">{{ supervisor.name }}</h3>
            </div>
            <div class="dato">
              <h3>Entradas: </h3>
              <h3 class="success">{{ entradas }}</h3>
            </div>
            <div class="dato">
              <h3>Salidas: </h3>
              <h3 class="danger">{{ salidas }}</h3>
            </div>
            <div class="dato">
              <h3>Estado: </h3>
              <h3 :class="reposoActivo ? 'danger' : 'success'">{{ reposoActivo ? 'En reposo' : 'Activo' }}</h3>
            </div>
            <div v-if="reposoDetalle" class="dato">
              <h3>Motivo: </h3>
              <h3 class="danger">{{ reposoDetalle?.motivo }}</h3>
            </div>
            <div v-if="reposoDetalle" class="dato">
              <h3>Desde: </h3>
              <h3 class="danger">{{ reposoDetalle?.inicio }}</h3>
            </div>
            <div v-if="reposoDetalle" class="dato">
              <h3>Hasta: </h3>
              <h3 class="danger">{{ reposoDetalle?.culminacion }}</h3>
            </div>
          </div>
        </div>
        <div class="tabla">
          <h2>Asistencias</h2>
          <table>
            <thead>
              <tr>
                <th>Fecha - Hora</th>
                <th>Tipo</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="asistencia in asistencias.data" :key="asistencia.id">
                <td style="font-weight: 600;">{{ asistencia.fecha_hora }}</td>
                <td :style="asistencia.tipo === 'Entrada' ? 'color: #41f1b6; font-weight: 600' : 'color: #ff7782; font-weight: 600'">{{ asistencia.tipo }}</td>
              </tr>
              <tr v-if="asistencias.data.length === 0">
                <td colspan="2" style="text-align: center;">No hay registros de asistencias</td>
              </tr>
            </tbody>
          </table>
          <div class="paginacion">
            <!-- Botón Inicio -->
            <button
              :disabled="asistencias.current_page === 1"
              @click="goToPage(`${asistencias.path}?page=1`)"
            >Inicio</button>

            <!-- Botón Anterior -->
            <button
              :disabled="!asistencias.prev_page_url"
              @click="goToPage(asistencias.prev_page_url)"
            >Anterior</button>

            <!-- Página actual -->
            <button class="activo">{{ asistencias.current_page }}</button>

            <!-- Botón Siguiente -->
            <button
              :disabled="!asistencias.next_page_url"
              @click="goToPage(asistencias.next_page_url)"
            >Siguiente</button>

            <!-- Botón Final -->
            <button
              :disabled="asistencias.current_page === asistencias.last_page"
              @click="goToPage(`${asistencias.path}?page=${asistencias.last_page}`)"
            >Final</button>
          </div>
        </div>
      </div>
    </main>
    <!-- FIN DEL MAIN -->
</div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

/* VARIABLES ROOT */
:root {
  --color-primary: #7380ec;
  --color-danger: #ff7782;
  --color-success: #41f1b6;
  --color-warning: #ffbb55;
  --color-white: #fff;
  --color-info-dark: #7d8da1;
  --color-info-light: #dce1eb;
  --color-dark: #363949;
  --color-light: rgba(132, 139, 200, 0.18);
  --color-primary-variant: #111e88;
  --color-dark-variant: #677483;
  --color-background: #f6f6f9;

  --card-border-radius: 2rem;
  --border-radius: 0.4rem;
  --border-radius: 0.8rem;
  --border-radius: 1.2rem; 

  --card-padding: 1.8rem;
  --padding: 1.2rem;

  --box-shadow: 0 2rem 3rem var(--color-light);
}

* {
  padding: 0;
  margin: 0;
  outline: 0;
  appearance: none;
  border: 0;
  text-decoration: none;
  list-style: none;
  box-sizing: border-box;
}

.body {
  height: 100vh;
  font-family: "poppins", "sans-serif";
  font-size: 0.88rem;
  background:  #f6f6f9;
  user-select: none;
  overflow-x: hidden;
  color: #363949;

  display: grid;
  gap: 1.8rem;      
  grid-template-columns: 14rem auto  ;
}


.links {
  color: #363949;
}

img {
  display: block;
  width: 100%;
}

h1{
  font-weight: 800;
  font-size: 1.8rem;
}

h2 {
  font-weight: 600;
  font-size: 1.4rem;
}

h3 {
  font-weight: 600;
  font-size: 0.87rem;
}

h4 {
  font-size: 0.8rem;
}

h5 {
  font-size: 0.77rem;
}

small {
  font-size: 0.75rem;
}

.profile-photo {
  width: 2.8rem;
  height: 2.8rem;
  border-radius: 50%;
  overflow: hidden;
}

.text-muted {
  color: #7d8da1;
}

p {
  color:  #677483;
}

b {
  color: #363949;
}

.primary {
  color: #7380ec;
}

.danger {
  color: #ff7782;
  font-weight: 600;
}

.success {
  color: #41f1b6;
  font-weight: 600;
}

.warning {
  color: #ffbb55;
}

aside {
  height: 100vh;
}

aside .top {
  margin-left: 0.7rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: 1.4rem;
}

aside .logo { 
  display: flex;
  gap: 0.8rem;
}

aside .logo img {
  width: 2rem;
  height: 2rem;
}

aside .close {
  display: none;
}

/* SIDEBAR */

aside .sidebar {
  display: flex;
  flex-direction: column;
  height: 85vh;
  position: relative;
  top: 3rem;
}

aside h3 {
  font-weight: 500;
}

.sidebar .links {
  display: flex;
  color: #7d8da1;
  margin-left: 2rem;
  gap: 1rem;
  align-items: center;
  position: relative;
  height: 3.7rem;
  transition: all 300ms ease;
}

.sidebar .links span {
  font-size: 1.6rem;
  transition: all 300ms ease;
}

.sidebar .links:last-child{
  position: absolute;
  bottom: 2rem;
  width: 100%;
}

.sidebar .links.active{
  background: rgba(132, 139, 200, 0.18);
  color: #7380ec;
  margin-left: 0;
}

.sidebar .links.active:before {
  content: "";
  width: 6px;
  height: 100%;
  background: #7380ec;
}

.sidebar .links.active span {
  color: #7380ec;
  margin-left: calc(1rem - 3px);
}

.sidebar .links:hover {
  color: #7380ec;
}

.sidebar .links:hover span {
  margin-left: 1rem;
}

/* MAIN */

main {
  margin-top: 1.4rem;
  margin-right: 0.8rem;
}

.asis_rec {
  margin-top: 2rem;
  display: grid;
  grid-template-columns: auto auto;
  gap: 1.2rem;
}

.asis_rec h2 {
  padding-left: 0.6rem;
}

.asis_rec table {
  background: #fff;
  width: 100%;
  border-radius: 1.2rem;
  padding: 1.8rem;
  text-align: center;
  box-shadow:  0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ease;
}

.asis_rec table:hover {
  box-shadow: none;
}

.asis_rec table tbody td {
  height: 2.8rem;
  border-bottom: 1px solid  rgba(132, 139, 200, 0.18);
  color:  #677483;
}

.asis_rec table tbody tr {
  transition: all 300ms ease;
}

.asis_rec table tbody tr:last-child td {
  border: none;
}

.asis_rec .paginacion {
  text-align: center;
  margin-top: 1.5rem;
}

.asis_rec .paginacion button {
  margin: 0 0.2rem 0.5rem;
  padding: 0.5rem 1rem;
  border: 1px solid #677483;
  background: #fff;
  color: #363949;
  border-radius: 0.8rem;
  cursor: pointer;
  transition: all 300ms;
}

.asis_rec .paginacion button:hover {
  background: transparent;
  color: #7380ec;
  border: 1px solid #7380ec;
}

.asis_rec .paginacion button[disabled] {
  background: #ccc;
  cursor: not-allowed;
}

.asis_rec .paginacion button.activo {
  background: #7380ec;
  color: #fff;
  font-weight: bold;
}

.asis_rec .listaDatos {
  background: #fff;
  width: 100%;
  border-radius: 1.2rem;
  display: grid;
  grid-template-columns: 1fr 1fr;
  padding: 1.8rem;
  text-align: center;
  box-shadow:  0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ease;
}

.asis_rec .listaDatos:hover {
  box-shadow: none;
}

.asis_rec .listaDatos .dato {
  gap: 0.4rem;
  display: flex;
  padding: 0.7rem 1.6rem;
}

.asis_rec .listaDatos .dato-img {
  height: 6rem;
  padding: 0rem 1.6rem;
}

.asis_rec .listaDatos .dato-info  {
  padding: 0rem 0rem;
  display: flex;
  justify-content:end;
  flex-direction: column;
}

/* RIGHT */

.right .top {
  display: flex;
  justify-content: end;
  gap: 2rem;
}

.right .top button {
  display: none;
}

.right .top .recargar span {
  cursor: pointer;
  opacity: 0.6;
  transition: all 300ms ease;
}

.right .top .recargar span:hover {
  opacity: 1;
}

.right .top .profile {
  display: flex;
  gap: 2rem;
  text-align: right;
}

/* FILTROS */

.right .sales {
  margin-top: 1rem;
}

.right .sales h2 {
  margin-bottom: 0.8rem;
}

.right .sales .item {
  background: #fff;
  display: flex;
  align-items: center;
  gap: 0.6rem;
  width: 100%;
  padding: 1.4rem 1.8rem;
  border-radius: 1.2rem;
  box-shadow: 0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ease;
}

.right .sales .item:hover {
  box-shadow: none;
}

.right .sales .item .opciones {
  display: flex;
  width: 100%;
}

.right .sales .item .cantidad {
  display: flex;
  align-items: center;
  margin-left: 1rem;
  min-width: 6rem;
  gap: 0.4rem;
  font-size: 1.2rem;
  font-weight: 600;
  color: #363949;
}

.right .sales .item .opciones .links {
  background: transparent;
  padding: 0.6rem 1.2rem;
  border-radius: 0.8rem;
  font-weight: 500;
  color: #7380ec;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.4rem;
  transition: all 300ms ease;
}

.right .sales .item .opciones .links:hover {
  background: rgba(115, 128, 236, 0.1);
}

.right .sales .item .opciones .links-delete {
  background: transparent;
  padding: 0.6rem 1.2rem;
  border-radius: 0.8rem;
  font-weight: 500;
  color: #ff7782;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.4rem;
  transition: all 300ms ease;
}

.right .sales .item .opciones .links-delete:hover {
  background: rgba(236, 115, 115, 0.1);
}

/* MEDIA QUERIES */

@media screen and (max-width: 1275px) {
  .body {
    width: 100%;
    gap: 1.2rem;
    grid-template-columns: 7rem auto;
  }

  aside .logo h2{
    display: none;
  }

  aside .sidebar h3 {
    display: none;
  }

  aside .sidebar .links {
    width: 5.6rem;
  }

  aside .sidebar .links:last-child {
    position: relative;
    margin-top: 1.8rem;
  }

  .right {
    margin-right: 0.4rem;
  }

  .right .sales .item .opciones {
    text-align: center;
  }

  .asis_rec {
    grid-template-columns: 1fr;
  }

  .asis_rec table tbody td {
    width: 50%;
  }

}

@media screen and (max-width: 768px) {
  .body {
    width: 100%;
    grid-template-columns: 1fr;
  }

  aside {
    position: fixed;
    left: -100%;
    background: #fff;
    width: 18rem;
    z-index: 3;
    box-shadow: 1rem 3rem 4rem rgba(132, 139, 200, 0.18);
    height: 100vh;
    padding-right: 1.8rem;
    display: block;
    transition: left 0.4s
  }

  aside.show-menu {
    left: 0;
  }

  aside .logo {
    margin-left: 1rem;
  }

  aside .logo h2 {
    display: inline;
  }

  aside .sidebar h3 {
    display: inline;
  }

  aside .sidebar .links {
    width: 100%;
    height: 3.4rem;
  }

  aside .sidebar .links:last-child {
    position: absolute;
    bottom: 5rem;
  }

  aside .close {
    display: inline-block;
    cursor: pointer;
  }

  main {
    margin: 0 1.2rem;
    margin-top: 3.3rem;
    position: relative;
  }

  main .asis_rec {
    position: relative;
    margin: 3rem 0 0 0;
    width: 100%;
  }

  main .asis_rec .listaDatos {
    padding: 1.8rem;
    grid-template-columns: 1fr;
  }

  main .asis_rec table {
    width: 100%;
    min-width: 380px;
    margin: 0;
  }

  .right {
    position: relative;
    width: 100%;
    margin: 4rem 0 4rem;
  }
  
  .right .sales .item .opciones {
    text-align: center;
    display: grid;
    grid-template-columns: 1fr 1fr;
  }

  .right .sales .item .opciones .links, .links-delete {
    margin: auto;
    width: 11rem;
  }
  
  h1 {
    margin-bottom: 0.8rem;
  }

  h2 {
    margin-bottom: 1rem;
  }

  .right .top {
    position: fixed;
    top: 0;
    left: 0;
    align-items: center;
    padding: 0 0.8rem;
    height: 4.6rem;
    background: white;
    width: 100%;
    margin: 0;
    z-index: 2;
    box-shadow: 0 1rem 1rem rgba(132, 139, 200, 0.18);
  }

  .right .top button {
    display: inline-block;
    background: transparent;
    cursor: pointer;
    color: #363949;
    position: absolute;
    left: 1rem;
  }

  .right .top button span {
    font-size: 2rem;
  }

}
</style>