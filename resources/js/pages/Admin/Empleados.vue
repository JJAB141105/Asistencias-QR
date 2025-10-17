<script setup>
import { usePage, router, Link } from '@inertiajs/vue3'
import axios from 'axios'
import { ref, onMounted, onBeforeUnmount} from 'vue'

const { props } = usePage()

const fotoKey = ref(Date.now())

//usuario
const user = props.auth?.user

//reposos
const reposos = ref(props.reposos)
const empleadosConReposo = props.empleadosConReposo
const reposoFinalizado = props.reposoFinalizado

//empleados
const empleados =  ref(props.empleados)
const totalEmpleados = ref(props.totalEmpleados)






//Datos empleados
const datosEmpleado = (id) => {
  router.visit(`/admin/empleados/${id}/datos`)
}

//Editar empleados
const editarEmpleado = (id) => {
  router.visit(`/admin/empleados/${id}/editar`)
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

const goToPage = (page) => {
  if (page) {
    router.visit(page)
  }
}

//menu
const sideMenu = ref(null)
const menuBtn = ref(null)
const closeBtn = ref(null)

//recargas
const recargarTotales = () => {
  axios.get('/admin/empleados/recarga').then(res => {
    empleados.value = res.data.empleados
    empleadosConReposo.value = res.data.empleadosConReposo
    reposoFinalizado.value = res.data.reposoFinalizado
    totalEmpleados.value = res.data.totalEmpleados
    reposos.value = res.data.reposos
  })
}


let intervalId

const estaEnPrimeraPagina = () => empleados.value.current_page === 1

onMounted(() => {
  //mostrar barra lateral
  menuBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.add('show-menu')
  })

  //cerrar barra lateral
  closeBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.remove('show-menu')
  })

  //alerta de registro exitoso
  if(props.success){
    alert(props.success)
  }

  // Recargar totales cada 5 segundos
  intervalId = setInterval(() => {
    if (estaEnPrimeraPagina()) {
      recargarTotales()
   }
    else {
      recargarDatos()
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
        <Link href="/admin/asistencias" class="links">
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
      <h1>Empleados</h1>
      <div class="right">
        <div class="top">
          <button ref="menuBtn">
            <span class="material-icons">menu</span>
          </button>
          <div class="recargar" @click="recargarTotales">
            <span class="material-icons">refresh</span>
          </div>
          <div class="profile">
            <div class="info">
              <p>Hey, <b>{{user.name}}</b></p>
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
              <div class="cantidad">
                <h3>Total: </h3>
                <h3 class="primary">{{ totalEmpleados }}</h3>
              </div>
              <Link class="cantidad links" href="/admin/reposos">
                <h3>En reposo: </h3>
                <h3 class="primary">{{ reposos }}</h3>
              </Link>
              <Link href="/admin/empleados/anadir" class="links">
                <h3>Añadir</h3>
                <span class="material-icons">add</span>
              </Link>
              <div class="cantidad">
                <h3 class="circulo"></h3>
                <h3 class="color">Reposo activo</h3>
              </div>
              <div class="cantidad">
                <h3 class="circulo-2"></h3>
                <h3 class="color">Reposo finaliza hoy</h3>
              </div>
            </div>
            <!-- <div class="buscador">
              <input 
                type="text" 
                placeholder="Buscar empleados..."
                class="buscador-input"
              >
              <span class="material-icons">search</span>
            </div> -->
          </div>
        </div>
      </div>

      <div class="asis_rec">
        <table>
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Cedula</th>
              <th>Telefono</th>
              <th>Correo</th>
              <th>Superior</th>
              <th></th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr 
              v-for="empleado in empleados.data" 
              :key="empleado.id"  
              :class="{ 
                dangers: empleadosConReposo.includes(empleado.id),
                warnings: reposoFinalizado.includes(empleado.id)
                }"
            >
              <td @click="datosEmpleado(empleado.id)" style="cursor: pointer;">{{ empleado.nombre }}</td>
              <td @click="datosEmpleado(empleado.id)" style="cursor: pointer;">{{ empleado.apellido }}</td>
              <td @click="datosEmpleado(empleado.id)" style="cursor: pointer;">{{ empleado.cedula }}</td>
              <td @click="datosEmpleado(empleado.id)" style="cursor: pointer;">{{ empleado.telefono }}</td>
              <td @click="datosEmpleado(empleado.id)" style="cursor: pointer;">{{ empleado.correo }}</td>
              <td @click="datosEmpleado(empleado.id)" style="cursor: pointer;">{{ empleado.supervisor.name }}</td>
              <td><span @click.stop="editarEmpleado(empleado.id)" class="material-icons primary" style="cursor: pointer;">edit</span></td>
              <td><span @click.stop="eliminarEmpleado(empleado)" class="material-icons danger" style="cursor: pointer;">delete</span></td>
            </tr>
            <tr v-if="empleados.data.length === 0">
              <td colspan="8" style="text-align: center;">No hay registros de empleados</td>
            </tr>
          </tbody>
        </table>
        <div class="paginacion">
          <!-- Botón Inicio -->
          <button
            :disabled="empleados.current_page === 1"
            @click="goToPage(`${empleados.path}?page=1`)"
          >Inicio</button>

          <!-- Botón Anterior -->
          <button
            :disabled="!empleados.prev_page_url"
            @click="goToPage(empleados.prev_page_url)"
          >Anterior</button>

          <!-- Página actual -->
          <button class="activo">{{ empleados.current_page }}</button>

          <!-- Botón Siguiente -->
          <button
            :disabled="!empleados.next_page_url"
            @click="goToPage(empleados.next_page_url)"
          >Siguiente</button>

          <!-- Botón Final -->
          <button
            :disabled="empleados.current_page === empleados.last_page"
            @click="goToPage(`${empleados.path}?page=${empleados.last_page}`)"
          >Final</button>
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
  position: absolute;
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
}

.dangers {
  background-color: #ffe5e5;
}

.success {
  color: #41f1b6;
}

.warning {
  color: #ffbb55;
}

.warnings {
  background: #fff7e1;
}
/* e1ffed */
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
  height: 86vh;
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

.asis_rec table tbody tr:hover {
  background: rgba(115, 128, 236, 0.1);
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

/* RIGHT */

.right .top {
  display: flex;
  justify-content: end;
  gap: 2rem;
}

.right .top .recargar span {
  cursor: pointer;
  opacity: 0.6;
  transition: all 300ms ease;
}

.right .top .recargar span:hover {
  opacity: 1;
}

.right .top button {
  display: none;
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
  text-align: left;
  align-items: center;
  margin-left: 1rem;
  gap: 0.4rem;
  font-size: 1.2rem;
  font-weight: 600;
  color: #363949;
}

.right .sales .item .cantidad .circulo {
  width: 2rem;
  height: 2rem;
  background: #ffd0d0;
  border-radius: 50%;
}

.right .sales .item .cantidad .circulo-2 {
  width: 2rem;
  height: 2rem;
  background: #ffe6a3;
  border-radius: 50%;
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
  gap: 0.4rem;
  transition: all 300ms ease;
}

.right .sales .item .opciones .links:hover {
  background: rgba(115, 128, 236, 0.1);
}

.right .sales .item .buscador {
  position: relative;
  width: auto;
}

.right .sales .item .buscador input {
  width: 100%;
  padding: 0.6rem 2.5rem 0.6rem 1rem;
  border: 1px solid #dce1eb;
  border-radius: 0.8rem;
  font-size: 0.88rem;
  color: #363949;
}

.right .sales .item .buscador input::placeholder {
  color: #dce1eb;
}

.right .sales .item .buscador span {
  position: absolute;
  right: 0.8rem;
  top: 50%;
  transform: translateY(-50%);
  color: #dce1eb;
  cursor: pointer;
}

.right .sales .item .filtrar_por {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  position: relative;
  color: #677483;
  padding: 0.6rem 1.2rem;
  border-radius: 0.8rem;
  font-weight: 500;
  transition: all 300ms ease;
}

.right .sales .item .filtrar_por:hover {
  color: #7380ec;
  background: rgba(115, 128, 236, 0.1);
}

.right .sales .item .filtrar_por ul {
  position: absolute;
  width: 9rem;
  top: 2.6rem;
  left: 0;
  background: #fff;
  box-shadow: 0 2rem 3rem rgba(132, 139, 200, 0.18);
  border-radius: 0.8rem;
  padding: 0.8rem 1.2rem;
  display: none;
  flex-direction: column;
  gap: 0.8rem;
  z-index: 2;
}

.right .sales .item .filtrar_por:hover ul {
  display: flex;
}

.right .sales .item .filtrar_por ul li {
  color: #677483;
  padding: 0.3rem;
  border-radius: 0.4rem;
  transition: all 300ms ease;
}

.right .sales .item .filtrar_por ul li.filtros {
  font-weight: 600;
  color: #363949;
  cursor: pointer;
}

.right .sales .item .filtrar_por ul li:hover {
  color: #7380ec;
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

  main {
    position: relative;
  }

  .right {
    margin-right: 0.4rem;
  }

  .right .sales .item {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 1.2rem;
  }

  .right .sales .item .opciones {
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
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
    margin-top: 8rem;
    padding: 0 1rem;
  }

  main .asis_rec {
    position: relative;
    margin: 3rem 0 0 0;
    width: 100%;
  }

  main .asis_rec table {
    width: 100%;
    min-width: 380px;
    margin: 0;
  }

  main table thead tr th:nth-child(5),
  main table thead tr th:nth-child(6) {
    display: none;
  }

  main table tbody tr td:nth-child(5),
  main table tbody tr td:nth-child(6) {
    display: none;
  }

  .right {
    position: relative;
    width: 100%;
    margin: 4rem 0 4rem;
  }

  h1 {
    margin-bottom: 0.8rem;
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