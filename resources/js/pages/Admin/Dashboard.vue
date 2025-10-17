<script setup>
import { usePage, router } from '@inertiajs/vue3'
import axios from 'axios'
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeUnmount } from 'vue'

const { props } = usePage()

const fotoKey = ref(Date.now())

//usuario
const user = props.auth?.user

//tarjetas y tabla
const totalEmpleados = ref(props.totalEmpleados)
const totalAsistencias = ref(props.totalAsistencias)
const totalSupervisores = ref(props.totalSupervisores)
const asistenciasRecientes = ref([...props.asistenciasRecientes])
const totalReposos = ref(props.totalReposos)

const supervisoresActivos = ref(
  props.supervisores.filter(s => props.usuariosActivos.includes(s.id)).length
)

const porcentajeEmpleados = ref(Math.round(((totalEmpleados.value - totalReposos.value) / (totalEmpleados.value === 0 ? 1 : totalEmpleados.value)) * 100))
const porcentajeAsistencias = ref(Math.round((totalAsistencias.value / (totalEmpleados.value === 0 ? 1 : totalEmpleados.value)) * 100))
const porcentajeSupervisores = ref(Math.round((supervisoresActivos.value / (totalSupervisores.value === 0 ? 1 : totalSupervisores.value)) * 100))

const recargarTotales = () => {
  axios.get('/admin/recarga').then(res => {
    totalEmpleados.value = res.data.totalEmpleados
    totalAsistencias.value = res.data.totalAsistencias 
    totalSupervisores.value = res.data.totalSupervisores
    asistenciasRecientes.value = res.data.asistenciasRecientes
    totalReposos.value = res.data.totalReposos
    comentarios.value = res.data.comentarios

    supervisoresActivos.value = res.data.supervisores.filter(s =>
      res.data.usuariosActivos.includes(s.id)
    ).length

    porcentajeEmpleados.value = Math.round(((totalEmpleados.value - totalReposos.value) / (totalEmpleados.value === 0 ? 1 : totalEmpleados.value)) * 100)
    porcentajeAsistencias.value = Math.round((totalAsistencias.value / (totalEmpleados.value === 0 ? 1 : totalEmpleados.value)) * 100)
    porcentajeSupervisores.value = Math.round((supervisoresActivos.value / (totalSupervisores.value === 0 ? 1 : totalSupervisores.value)) * 100)
  })
}

//comentarios
const noticias = ref(null)
const contador = ref(0)
const cantidad = ref(255)
const mensaje = ref('')
const comentarios = ref([...props.comentarios])
const cargando = ref(false)

//menu
const sideMenu = ref(null)
const menuBtn = ref(null)
const closeBtn = ref(null)

const enviarComentario = () => {  
  if (!mensaje.value.trim()) {
    alert('El comentario no puede estar vacío.')
    return
  }

  cargando.value = true

  axios.post('/comentarios', { mensaje: mensaje.value })
    .then(res => {
      comentarios.value.unshift(res.data.comentario)
      mensaje.value = ''
      cantidad.value = 255
      contador.value = 0
    })
    .catch(err => {
      console.error('Error al enviar comentario:', err)
    })    
    .finally(() => {
      cargando.value = false
    })
}

function caracteres(e) {
  const cant = e.target.value.length
  cantidad.value = 255 - cant
  if (cantidad.value === 0 && contador.value === 0) {
    contador.value++
    alert('CARACTERES AGOTADOS')
  }
}

function getCircleOffset(porcentaje) {
  const circunferencia = 2 * Math.PI * 36
  return circunferencia - (porcentaje / 100) * circunferencia
}

let intervalId = null

onMounted(() => {
  if (noticias.value) {
    noticias.value.addEventListener('keyup', caracteres)
  }
  //mostrar barra lateral
  menuBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.add('show-menu')
  })

  //cerrar barra lateral
  closeBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.remove('show-menu')
  })

  // Recargar totales cada 5 segundos
  intervalId = setInterval(recargarTotales, 5000) 
})

onBeforeUnmount(() => {
  if (intervalId) clearInterval(intervalId)
})

//cerrar sesion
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
        <Link href="/admin/dashboard" class="links active">
          <span class="material-icons">grid_view</span>
          <h3>Panel</h3>
        </Link>

        <Link href="/admin/escaner" class="links">
          <span class="material-icons">qr_code_scanner</span>
          <h3>Escanear QR</h3>
        </Link>

        <Link href="/admin/empleados" class="links">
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
      <h1>Dashboard</h1>
      <!-- PERSPECTIVAS -->
      <div class="perspectivas">
        <!-- TARJETA 1 -->
        <Link class="links tarjeta1" href="/admin/empleados">
          <span class="material-icons">analytics</span>
          <div class="middle">
            <div class="lef">
              <h3>Empleados Activos</h3>
              <h2>{{ totalEmpleados - totalReposos }}/{{ totalEmpleados }}</h2>
            </div>
            <div class="progress">
              <svg>
                <circle 
                  cx="38" 
                  cy="38" 
                  r="36"
                  :stroke-dasharray="2 * Math.PI * 36"
                  :stroke-dashoffset="getCircleOffset(porcentajeEmpleados)"
                  ></circle>
              </svg>
              <div class="number">
                <p>{{ porcentajeEmpleados }}%</p>
              </div>
            </div>
          </div>
          <small class="text-muted">Hoy</small>
        </Link>
        <!-- FIN DE LAS TARJETA 1 -->
         
         <!-- TARJETA 2 -->
        <Link class="links tarjeta2" href="/admin/asistencias">
          <span class="material-icons">bar_chart</span>
          <div class="middle">
            <div class="lef">
              <h3>Entradas registradas</h3>
              <h2>{{ totalAsistencias }}/{{ totalEmpleados }}</h2>
            </div>
            <div class="progress">
              <svg>
                <circle
                  cx="38"
                  cy="38"
                  r="36"
                  :stroke-dasharray="2 * Math.PI * 36"
                  :stroke-dashoffset="getCircleOffset(porcentajeAsistencias)"
                ></circle>
              </svg>
              <div class="number">
                <p>{{ porcentajeAsistencias }}%</p>
              </div>
            </div>
          </div>
          <small class="text-muted">Hoy</small>
        </Link>
        <!-- FIN DE TARJETA 2 -->

         <!-- TARJETA 3 -->
        <Link class="links tarjeta3" href="/admin/supervisores">
          <span class="material-icons">stacked_line_chart</span>
          <div class="middle">
            <div class="lef">
              <h3>Supervisores Activos</h3>
              <h2>{{ supervisoresActivos }}</h2>
            </div>
            <div class="progress">
              <svg>
                <circle
                  cx="38"
                  cy="38"
                  r="36"
                  :stroke-dasharray="2 * Math.PI * 36"
                  :stroke-dashoffset="getCircleOffset(porcentajeSupervisores ? porcentajeSupervisores : 0)"
                ></circle>
              </svg>
              <div class="number">
                <p>{{ porcentajeSupervisores ? porcentajeSupervisores : 0}}%</p>
              </div>
            </div>
          </div>
          <small class="text-muted">Hoy</small>
        </Link>
        <!-- FIN DE TARJETA 3 -->
      </div>
      <!-- FIN DE PERSPECTIVAS -->
      <div class="asis_rec">
        <h2>Asistencias Recientes</h2>
        <table>
          <thead>
            <tr>
              <th>Nombre</th> 
              <th>Apellido</th>
              <th>Cedula</th>
              <th>Fecha - Hora</th>
              <th>Tipo</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="asistencia in asistenciasRecientes" :key="asistencia.id">
              <td>{{ asistencia.empleado.nombre }}</td>
              <td>{{ asistencia.empleado.apellido }}</td>
              <td>{{ asistencia.empleado.cedula }}</td>
              <td style="font-weight: 600;">{{ asistencia.fecha_hora }}</td>
              <td :class="asistencia.tipo === 'Entrada' ? 'success' : 'danger'">{{ asistencia.tipo }}</td>
            </tr>
          </tbody>
        </table>
        <Link class="links" href="/admin/asistencias">Mostrar todo</Link>
      </div>
    </main>
    <!-- FIN DEL MAIN -->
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
      <!-- FIN DEL TOP -->
      <div class="act_rec">
        <h2>Actualizaciones</h2>
        <div class="actualizaciones">
          <div v-if="cargando" class="spinner">
            <span class="material-icons spin">autorenew</span>
            <p>Cargando comentarios...</p>
          </div>
          <div v-for="comentario in comentarios" :key="comentario.id" class="actualizacion">
            <div class="profile-photo">
              <img :src="`/img/foto_perfil/${comentario.user.name}.jpg`" 
                alt="Perfil"
                @error="e => e.target.src = '/img/foto_perfil/Desconocido.jpg'"
              >
            </div>
            <div class="mensaje">
              <p><b>{{ comentario.user.name }}</b> {{ comentario.mensaje }}</p>
              <small class="text-muted">{{ new Date(comentario.created_at).toLocaleString() }}</small>
            </div>
          </div>
        </div>
      </div>
      <!-- FIN DE ACTUALIZACIONES RECIENTES -->
      <div class="sales">
        <div class="comentario">
          <div class="caja">
            <textarea v-model="mensaje" ref="noticias" id="noticias" rows="8" cols="50" maxlength="255" placeholder="Escribe tu comentario aqui"></textarea>
          </div>
          <div class="caracteres">
            <small class="text-muted">Caracteres disponibles: <span id="cantidad">{{cantidad}}</span>/255</small>
          </div>
        </div>
        <div class="item add-product" @click="enviarComentario">
          <div>
            <span class="material-icons">send</span>
            <h3>Enviar</h3>
          </div>
        </div>
      </div>
    </div>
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
  gap: 1rem;      
  grid-template-columns: 14rem auto minmax(16rem, 23rem) ;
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
}

main .date {
  display: inline-block;
  background:  rgba(132, 139, 200, 0.18);
  border-radius: 0.4rem;
  margin-top: 1rem;
  padding: 0.5rem 1.6rem;
}

main .date input {
  background: transparent;
  color: #363949;
}

main .perspectivas {
  display: grid;
  width: 100%;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
}

main .perspectivas > .links {
  background: #fff;
  padding: 1.8rem;
  border-radius: 2rem;
  margin-top: 1rem;
  box-shadow:  0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ;
}

main .perspectivas > .links:hover {
  box-shadow: none;
  transform: translateY(-5px);
}

main .perspectivas > .links span {
  background: #7380ec;
  padding: 0.5rem;
  border-radius: 50%;
  color: #fff;
  font-size: 2rem;
}

.perspectivas > .links.tarjeta2 span {
  background: #ff7782;
} 

.perspectivas > .links.tarjeta3 span {
  background: #41f1b6;
} 

.perspectivas > .links .middle {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.perspectivas h3 {
  margin: 1rem 0 0.6rem;
  font-size: 1rem;
}

.perspectivas .progress {
  position: relative;
  width: 92px;
  height: 92px;
  border-radius: 50%;
}

.perspectivas svg {
  width: 7rem;
  height: 7rem;
}

.perspectivas svg circle {
  fill: none;
  stroke: #7380ec; 
  stroke-width: 14;
  stroke-linecap: round;
  transform: translate(5px, 5px);
}


.perspectivas .progress .number {
  position: absolute;
  top: 0;
  left: 0;
  height: 100%;
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
}

.perspectivas small {
  margin-top: 1.3rem;
  display: block;
}

/* ASISTENCIAS RECIENTES */

.asis_rec {
  margin-top: 2rem;
}

.asis_rec h2 {
  margin-bottom: 0.8rem;
}

.asis_rec table {
  background: #fff;
  width: 100%;
  border-radius: 2rem;
  padding: 1.8rem;
  text-align: center;
  box-shadow:  0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ease;
}

.asis_rec table:hover {
  box-shadow: none;
}

table tbody td {
  height: 2.8rem;
  border-bottom: 1px solid  rgba(132, 139, 200, 0.18);
  color:  #677483;
}

table tbody tr:last-child td {
  border: none;
}

.asis_rec .links {
  text-align: center;
  display: block;
  margin: 1rem auto;
  color: #7380ec;
}

/* RIGHT */

.right{
  margin-top: 1.4rem;
  margin-right: 0.7rem;
}

.right .top {
  display: flex;
  justify-content: end;
  gap: 1rem;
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
  gap: 1rem;
  text-align: right;
}

/* ACTUALIZACIONES RECIENTE */

.right .act_rec {
  margin-top: 1rem;
}

.right .act_rec h2{
  margin-bottom: 0.8rem;
}

.right .act_rec .actualizaciones {
  background: #fff;
  height: 12rem;
  padding: 1.8rem;
  border-radius: 2rem;
  overflow-y: auto;
  box-shadow:  0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ease;
}

.right .act_rec .actualizaciones:hover {
  box-shadow: none;
}

.spinner {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #555;
  margin-bottom: 1rem;
}

.spin {
  animation: girar 1s linear infinite;
}

@keyframes girar {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.right .act_rec .actualizaciones .actualizacion {
  display: grid;
  grid-template-columns: 2.6rem auto;
  gap: 1rem;
  margin-bottom: 2rem;
}

/* COMENTARIOS */

.right .sales {
  margin-top: 1rem;
}

.right .sales h2 {
  margin-bottom: 0.8rem;
}

.right .sales .comentario {
  background: #fff;
  padding: 1.8rem;
  border-radius: 2rem;
  box-shadow:  0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ease;
}

.right .sales .comentario:hover {
  box-shadow: none;
}

.right .sales .comentario .caja {
  margin-top: 1rem;
}

.right .sales .comentario .caja textarea {
  width: 100%;
  background: transparent;
  color: #363949;
  resize: none;
  transition: all 300ms ease;
}
.right .sales .comentario .caracteres {
  text-align: right;
  margin-top: 0.4rem;
}

.right .sales .item {
  background: #fff;
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.4rem 1.8rem;
  border-radius: 1.2rem;
  box-shadow: 0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ease;
}

.right .sales .item:hover {
  box-shadow: none;
}

.right .sales .add-product {
  cursor: pointer;
  margin-top: 0.4rem;
  background: transparent;
  border: 2px dashed #7380ec;
  color: #7380ec;
  display: flex;
  align-items: center;
  justify-content: center;
}

.right .sales .add-product div {
  display: flex;
  align-items: center;
  gap: 0.6rem;
}

/* MEDIA QUERIES */

@media screen and (max-width: 1275px) {
  .body {
    width: 100%;
    grid-template-columns: 7rem auto 23rem;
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

  main .perspectivas {
    grid-template-columns: 1fr;
    gap: 0;
  }

  main {
    position: relative;
  }

  main .asis_rec{
    width: 94%;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    margin-top: 2rem;
  }

  main .asis_rec table {
    width: 83vw;
  }

  main .asis_rec .links {
    width: 83vw;
  }

  main table thead tr th:nth-child(4) {
    display: none;
  }

  main table tbody tr td:nth-child(4) {
    display: none;
  }

  .right .act_rec .actualizaciones {
    height: 19rem;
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

  .right {
    width: 94%;
    margin: 0 auto 4rem;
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
