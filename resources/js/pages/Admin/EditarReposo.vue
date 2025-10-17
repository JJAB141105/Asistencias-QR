<script setup>
import { useForm, usePage, router } from '@inertiajs/vue3'
import axios from 'axios'
import { Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

const { props } = usePage()

const fotoKey = ref(Date.now())

//usuario
const user = props.auth?.user

//supervisores
const supervisores = props.supervisores

const reposo = props.reposo

//empleado
const empleados = props.empleados

//empleado seleccionado
const empleadoSeleccionado = ref(null)


//datos del empleado
const form = useForm({
  id: reposo.id,
  nombre: reposo.empleado.nombre,
  apellido: reposo.empleado.apellido,
  cedula: reposo.empleado.cedula,
  telefono: reposo.empleado.telefono,
  correo: reposo.empleado.correo,
  id_supervisor: reposo.empleado.id_supervisor,
})

const actualizarFormulario = (event) => {
    const id = parseInt(event.target.value)
    const encontrado = empleados.find(e => e.id === id)
    if (encontrado) {
        empleadoSeleccionado.value = encontrado
        form.id = encontrado.id
        form.nombre = encontrado.nombre
        form.apellido = encontrado.apellido
        form.cedula = encontrado.cedula
        form.telefono = encontrado.telefono 
        form.correo = encontrado.correo
        form.id_supervisor = encontrado.id_supervisor

        form_reposo.value.empleado_id = encontrado.id
    }
}

//
const form_reposo = ref({
  empleado_id: reposo.id,
  inicio: reposo.inicio,
  culminacion: reposo.culminacion,
  motivo: reposo.motivo,
})

const errors = ref({})

const submit = () => {
  if (form_reposo.value.inicio > form_reposo.value.culminacion) {
    alert('La fecha de inicio no puede ser mayor que la fecha de culminacion.')
    return
  }

  router.put(`/admin/reposos/${reposo.id}`, form_reposo.value, {
    onError: (e) => { errors.value = e },
    onSuccess: () => {
      alert('Reposo actualizado correctamente.')
      router.visit('/admin/reposos')
    }
  })
}

//menu
const sideMenu = ref(null)
const menuBtn = ref(null)
const closeBtn = ref(null)

onMounted(() => {
  //mostrar barra lateral
  menuBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.add('show-menu')
  })

  //cerrar barra lateral
  closeBtn.value.addEventListener('click', () => {
    sideMenu.value.classList.remove('show-menu')
  })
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
        <Link href="/admin/empleados" class="links">
          <span class="material-icons">groups</span>
          <h3>Empleados</h3>
        </Link>
        <Link href="/admin/exportar" class="links">
          <span class="material-icons">description</span>
          <h3>Exportar</h3>
        </Link>
        <Link href="/admin/reposos" class="links active">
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
      <h1>Editar Reposo</h1>
      <div class="right">
        <div class="top">
          <button ref="menuBtn">
            <span class="material-icons">menu</span>
          </button>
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
            <div>
                <select id="empleado" name="empleado" @change="actualizarFormulario($event)" class="seleccion">
                    <option value="" disabled selected>Seleccione un empleado</option>
                    <option v-for="empleado in empleados" :value="empleado.id" :key="empleado.id">
                        {{ empleado.nombre }} - {{ empleado.apellido }} - {{ empleado.cedula }}
                    </option>
                    <option value="" v-if="props.empleados.length === 0" class="danger">
                        No hay empleados disponibles para asignar reposo.
                    </option>
                </select>
            </div>
            <div class="formulario">
              <div>
                <label for="nombre">Nombre</label>
                <input id="nombre" name="nombre" v-model="form.nombre" type="text" required maxlength="50" disabled>
              </div>
              <div>
                <label for="apellido">Apellido</label>
                <input id="apellido" name="apellido" v-model="form.apellido" type="text" required maxlength="50" disabled>
              </div>
              <div>
                <label for="cedula">Cédula</label>
                <input id="cedula" name="cedula" v-model="form.cedula" type="text" required maxlength="10" disabled>
              </div>
              <div>
                <label for="telefono">Teléfono</label>
                <input id="telefono" name="telefono" v-model="form.telefono" type="text" required maxlength="15" disabled>
              </div>
              <div>
                <label for="correo">Correo</label>
                <input id="correo" name="correo" v-model="form.correo" type="email" required maxlength="100" disabled>
              </div>
              <div>
                <label for="id_supervisor">Supervisor</label>
                <select id="id_supervisor" name="id_supervisor" v-model="form.id_supervisor" required disabled>
                  <option v-for="supervisor in supervisores" :key="supervisor.id" :value="supervisor.id">
                    {{ supervisor.name }} - {{ supervisor.role }}
                  </option>
                </select>
              </div>
            </div>
            <form @submit.prevent="submit" class="formulario">
              <div>
                <label for="inicio">Inicio</label>
                <input id="inicio" name="inicio" type="date" v-model="form_reposo.inicio" :max="form_reposo.culminacion || null" required>
                <div v-if="errors.inicio" class="danger">{{ errors.inicio }}</div>
              </div>
              <div>
                <label for="culminacion">Culminacion</label>
                <input id="culminacion" name="culminacion" type="date" v-model="form_reposo.culminacion" :min="form_reposo.inicio || null" required>
                <div v-if="errors.culminacion" class="danger">{{ errors.culminacion }}</div>
              </div>
              <div>
                <label for="motivo">Motivo</label>
                <input id="motivo" name="motivo" type="text" v-model="form_reposo.motivo" required maxlength="150" placeholder="Presenta ...">
                <div v-if="errors.motivo" class="danger">{{ errors.motivo }}</div>
              </div>
              <div>
                <label for="empleado_id"></label>
                <input name="empleado_id" id="empleado_id" type="hidden" v-model="form_reposo.empleado_id">
              </div>
              <button type="submit">Guardar cambios</button>
            </form>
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

.success {
  color: #41f1b6;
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

/* RIGHT */

.right .top {
  display: flex;
  justify-content: end;
  gap: 2rem;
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
  width: 100%;
  height: auto;
  padding: 1.4rem 1.8rem;
  text-align: center;
  border-radius: 1.2rem;
  box-shadow: 0 2rem 3rem rgba(132, 139, 200, 0.18);
  transition: all 300ms ease;
}

.right .sales .item:hover {
  box-shadow: none;
}

.seleccion {
  width: 100%;
  padding: 0.6rem 1rem;
  border: 1px solid #dce1eb;
  border-radius: 0.4rem;
  font-size: 0.9rem;
  margin-bottom: 1.4rem;
  color: #363949;
  transition: all 300ms ease; 
}

.seleccion:focus,
.seleccion:hover {
  border: 1px solid #7380ec;
  box-shadow: 0 0 0.4rem rgba(115, 128, 236, 0.4);
}

.formulario {
  display: grid;
  text-align: left;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1rem;
  width: 100%;
}

.formulario div {
  display: flex;
  flex-direction: column;
  gap: 0.8rem;
}

.formulario label {
  font-weight: 600;
}

.formulario input {
  padding: 0.6rem 1rem;
  border: 1px solid #dce1eb;
  border-radius: 0.4rem;
  font-size: 0.9rem;
  color: #363949;
  transition: all 300ms ease; 
}

.formulario input:focus,
.formulario input:hover {
  border: 1px solid #7380ec;
  box-shadow: 0 0 0.4rem rgba(115, 128, 236, 0.4);
}

.formulario button {
  grid-column: span 2;
  padding: 0.8rem;
  background: #7380ec;
  color: white;
  font-weight: 600;
  border-radius: 0.4rem;
  cursor: pointer;
  transition: background 300ms ease;
}

.formulario button:hover {
  background: #111f88f2;
}

.formulario .danger {
  font-size: 0.75rem;
  margin-top: -0.4rem;
}

.formulario select {
  padding: 0.6rem 1rem;
  border: 1px solid #dce1eb;
  border-radius: 0.4rem;
  font-size: 0.9rem;
  color: #363949;
  background: white;
  transition: all 300ms ease; 
}

.formulario select:focus,
.formulario select:hover {
  border: 1px solid #7380ec;
  box-shadow: 0 0 0.4rem rgba(115, 128, 236, 0.4);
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

  .formulario {
    grid-template-columns: 1fr;
    gap: 1.1rem;
  }

  .formulario button {
    grid-column: span 1;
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