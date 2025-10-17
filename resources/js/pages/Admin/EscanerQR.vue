<script setup>
import { usePage, router } from '@inertiajs/vue3'
import { onMounted, onBeforeUnmount, ref } from 'vue'
import { BrowserQRCodeReader } from '@zxing/browser'
import { Link } from '@inertiajs/vue3';
import axios from 'axios'
 
const { props } = usePage()

const fotoKey = ref(Date.now())
 
//usuario
const user = props.auth?.user

//asistencias recientes
const asistenciasRecientes = ref(props.asistenciasRecientes)
const entradasHoy = ref(props.entradasHoy)
const salidasHoy = ref(props.salidasHoy)

//recarga
const recargarTotales = () => {
  axios.get('/admin/escaner/recarga').then(res => {
    asistenciasRecientes.value = res.data.asistenciasRecientes
    entradasHoy.value = res.data.entradasHoy
    salidasHoy.value = res.data.salidasHoy
  })
}

//scanner
const resultado = ref('')
const escaneando = ref(true)
const animacion = ref(null)
const videoElementId = 'video'
let codeReader 
let scannerControls
const mensajeAnimacion = ref('')

const vibrar = (tipo) => {
  if (navigator.vibrate) {
    navigator.vibrate(tipo === 'success' ? [100, 50, 100] : [300])
  }
}

const reproducirSonido = (tipo) => {
  const audio = new Audio(`/sounds/${tipo}.mp3`)
  audio.play()
}

const mostrarAnimacion = (tipo, mensaje) => {
  animacion.value = tipo
  mensajeAnimacion.value = mensaje
  setTimeout(() => {
    animacion.value = null
    mensajeAnimacion.value = ''
  }, 2000)
}

const procesarQR = (codigo) => {
  if (!escaneando.value) return
  escaneando.value = false
  resultado.value = codigo

  axios.post('/api/asistencia', { codigo })
    .then(res => {
      vibrar('success')
      reproducirSonido('success')
      mostrarAnimacion('success', res.data.message || 'Escaneo exitoso')
    })
    .catch(err => {
      vibrar('error')
      reproducirSonido('error')
      mostrarAnimacion('error', err.response?.data?.message || 'Código inválido')
    })
    .finally(() => {
      setTimeout(() => {
        escaneando.value = true
      }, 2000)
    })
}

//menu
const sideMenu = ref(null)
const menuBtn = ref(null)
const closeBtn = ref(null)

let intervalId = null

onMounted(async () => {
  //mostrar barra lateral
  menuBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.add('show-menu')
  })

  //cerrar barra lateral
  closeBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.remove('show-menu')
  })

  //iniciar escaner
  codeReader = new BrowserQRCodeReader()
  scannerControls = await codeReader.decodeFromVideoDevice(
    null,
    videoElementId,
    (result, err, controls) => {
      if (result) {
      procesarQR(result.getText())
      }
    },
    { fps: 15, qrbox: { width: 250, height: 250 } },
  )

  if(props.success){
    alert(props.success)
  }
 
  // Recargar totales cada 5 segundos
  intervalId = setInterval(recargarTotales, 5000) 
})

onBeforeUnmount(async () => {
  if (scannerControls) {
    try {
      scannerControls.stop() 
    } catch (e) {
      console.error('Error al detener el escáner:', e)
    }
  }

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
        <Link href="/admin/dashboard" class="links" >
          <span class="material-icons">grid_view</span>
          <h3>Panel</h3>
        </Link>
        <Link href="/admin/escaner" class="links active">
          <span class="material-icons">qr_code_scanner</span>
          <h3>Escanear QR</h3>
        </Link>
        <Link href="/admin/empleados" class="links">
          <span class="material-icons">people</span>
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
        <h1>Escanear Codigo QR</h1>
      <div class="right">
        <div class="top">
          <div class="top">
            <button ref="menuBtn">
              <span class="material-icons">menu</span>
            </button>
            <div class="recargar" @click="recargarTotales">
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
        </div>
        <!-- FIN DE ACTUALIZACIONES RECIENTES -->
        <div class="sales">
          <div class="item">
            <div class="datos opciones">
              <div class="cantidad">
                <h3>Total Entradas: </h3>
                <h3 class="success">{{ entradasHoy }}</h3>
              </div>
              <div class="cantidad">
                <h3>Total Salidas: </h3>
                <h3 class="danger">{{ salidasHoy }}</h3>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="asis_rec">
        <div class="scanner-wrapper">
          <video :id="videoElementId" class="video-feed"></video>
          <div class="qr-guide"></div>
          <p v-if="resultado">Código escaneado: {{ resultado }}</p>

          <div v-if="animacion === 'success'" class="animacion success">
            <span class="material-icons">check_circle</span>
            <span>{{ mensajeAnimacion }}</span>
          </div>

          <div v-if="animacion === 'error'" class="animacion error">
            <span class="material-icons">error</span>
            <span>{{ mensajeAnimacion }}</span>
          </div>
        </div>
        <div class="act_rec">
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
                <td>{{ asistencia.fecha_hora }}</td>
                <td :class="asistencia.tipo === 'Entrada' ? 'success' : 'danger'">{{ asistencia.tipo }}</td>
              </tr>
            </tbody>
          </table>
          <Link class="links" href="/admin/asistencias">Mostrar todo</Link>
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

  --box-shadow: 0 2rem 3rem rgba(132, 139, 200, 0.18);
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

h1 {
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
  margin-right: 0.8rem;
}

.animacion {
  position: fixed;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  padding: 12px 20px;
  border-radius: 8px;
  color: white;
  display: flex;
  align-items: center;
  gap: 10px;
  font-weight: bold;
  z-index: 999;
  animation: fadeInOut 2s ease-in-out;
}

.animacion.success {
  background-color: #2ecc71;
}

.animacion.error {
  background-color: #e74c3c;
}

@keyframes fadeInOut {
  0% { opacity: 0; transform: translateY(-10px); }
  10% { opacity: 1; transform: translateY(0); }
  90% { opacity: 1; transform: translateY(0); }
  100% { opacity: 0; transform: translateY(-10px); }
}

.scanner-wrapper {
  position: relative;
  width: 20rem;
  height: 20rem;
  margin: 2rem auto;
  box-shadow: 0 2rem 3rem rgba(132, 139, 200, 0.18);
  border-radius: 1.2rem;
  background: #000;
  align-items: center;
  justify-content: center;
}

.video-feed {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 8px;
}

.qr-guide {
  position: absolute;
  top: 25%;
  left: 25%;
  width: 50%;
  height: 50%;
  border: 2px dashed #00ff00;
  border-radius: 8px;
  box-shadow: 0 0 10px rgba(0,255,0,0.5);
  pointer-events: none;
}

/* ASISTENCIAS RECIENTES */

.asis_rec {
  margin-top: 1rem;
  display: grid;
  grid-template-columns: 22rem 1fr;
  overflow-y: auto;
}

.asis_rec p {
  text-align: center;
  color: #363949;
}

.asis_rec h2 {
  margin-bottom: 1rem;
  text-align: center;
  margin-top: 1.6rem;
}

.asis_rec .act_rec {
  padding: 0 0.8rem;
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

.right .top {
  display: flex;
  justify-content: end;
  gap: 2rem;
  align-items: center;
  margin-bottom: 1rem;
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
  justify-content: flex-start;
  gap: 1.4rem;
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

  .asis_rec {
    grid-template-columns: 1fr;
    margin: 0;
  }

  .act_rec h2{
    margin-top: 1rem;
  }

  .right {
    margin-right: 0.4rem;
  }

  .right .sales .item .opciones {
    justify-content: space-around;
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
    margin: 0;
    width: 100%;
  }

  .act_rec {
    margin-top: 4.4rem;
  }

  .scanner-wrapper {
    margin-top: 0;
    width: 60%;
    height: 121%;
  }

  .right {
    position: relative;
    width: 100%;
    margin: 0;
    margin-top: 4rem;
    margin-bottom: 2rem;
  }

  .right .top {
    position: fixed;
    top: 0;
    left: 0;
    align-items: center;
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