<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { router } from '@inertiajs/vue3'

const email = ref('')
const password = ref('')
const error = ref('')

const login = async () => {
  try {
    const res = await axios.post('/api/login', {
      email: email.value,
      password: password.value,
    })

    localStorage.setItem('token', res.data.access_token)

    const role = res.data.user.role
    if (role === 'admin') {
      router.visit('/admin/dashboard')
    } else {
      router.visit('/supervisor/dashboard')
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'Error al iniciar sesión'
  }
}
</script>

<template>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">
<div class="body">
<div class="container">
    <div class="curved-shape"></div>
    <div class="form-box Login">
      <h2>Login</h2>
      <form @submit.prevent="login">
        <div class="input-box">
          <input 
            type="email" 
            id="email" 
            v-model="email" 
            required
            @focus="changeImg"
            @blur="resetImg"
          >
          <label for="email">Correo electrónico</label>
          <span class="material-icons">person</span>
        </div>

        <div class="input-box">
          <input type="password" id="password" v-model="password" required @focus="changeImg2" @blur="resetImg2">
          <label for="password">Contraseña</label>
          <span class="material-icons">lock</span>
        </div>

        <div class="input-box">
          <button class="btn" type="submit">Login</button>
        </div>
      </form>
      <div class="regi-link">
        <p v-show="error" class="error">{{ error }}</p>
      </div>
    </div>
    <div class="info-content Login">
      <h2>¡BIENVENIDO DE NUEVO!</h2>
      <p>Ingrese sus datos para entrar al sistema</p>
    </div>
  </div>
</div>
</template>

<style scoped>
* {
  margin: 0;
  padding: 0;;
  box-sizing: border-box;
  color: #fff;
  width: auto;
}
.body {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  width: auto;
  background: #1e1e23;
}
.container {
  position: relative;
  width: 750px;
  height: 450px;
  border: 2px solid #ff2770;
  box-shadow: 0 0 25px #ff2770;
  overflow: hidden;
}
.container .form-box {
  position: absolute;
  top: 0;
  width: 50%;
  height: 100%;
  display: flex;
  justify-content: center;
  flex-direction: column;
  align-items: center;
}
.form-box.Login {
  left: 0;
  padding: 0 40px;
}
.form-box h2 {
  font-size: 32px;
  text-align: center;
  font-weight: 600;
}
.form-box .input-box{
  position: relative;
  width: 100%;
  height: 70px;
  display: flex;
  margin: 10px;
  align-items: center;
}
.input-box input {
  width: 100%;
  height: 40px;
  background: transparent;
  border: none;
  outline: none;
  font-size: 18px;
  color: #fff;
  font-weight: 600;
  border-bottom: 2px solid #fff;
  padding-right: 23px;
  transition: .5s;
}
.input-box input:focus,
.input-box input:valid {
  border-bottom: 2px solid #ff2770;
}

.input-box label {
  position: absolute;
  top: 50%;
  left: 0;
  transform: translateY(-50%);
  font-size: 18px;
  color: #fff;
  transition: .5s;
}
.input-box input:focus ~ label,
.input-box input:valid ~ label {
  top: 8px;
  color: #ff2770;
}
.input-box span {
  position: absolute;
  top: 50%;
  right: 0;
  font-size: 28px;
  transform: translateY(-50%);
  transition: .5s;
}

.input-box input:focus ~ span,
.input-box input:valid ~ span {
  color: #ff2770;
}

.btn {
  position: relative;
  width: 100%;
  height: 45px;
  background: transparent;
  border-radius: 40px;
  cursor: pointer;
  font-size: 16px;
  font-weight: 500;
  border: 2px solid #ff2770;
  overflow: hidden;
  z-index: 1;
}
.btn::before {
  content: "";
  position: absolute;
  height: 300%;
  width: 100%;
  background: linear-gradient(#25252b, #ff2770, #25252b, #ff2770);
  top: -100%;
  left: 0;
  z-index: -1;
  transition: .5s;
}
.btn:hover:before {
  top: 0;
}
.regi-link {
  font-size: 14px;
  text-align: center;
  margin: 20px 0 10px;
}
.info-content {
  position: absolute;
  top: 0;
  height: 100%;
  width: 50%;
  display: flex;
  justify-content: center;
  flex-direction: column;
} 
.info-content.Login {
  right: 0;
  text-align: center;
  padding: 0 40px 60px 140px;
}
.info-content h2 {
  text-transform: uppercase;
  font-size: 35px;
  line-height: 1.3;
}
.info-content p {
  font-size: 16px;
}
.container .curved-shape {
  position: absolute;
  right: 0;
  top: -5px;
  height: 600px;
  width: 850px;
  background: linear-gradient(45deg, #25252b, #ff2770);
  transform: rotate(10deg) skewY(40deg);
  transform-origin: bottom right;
} 

@media screen and (max-width: 1275px) {
  .container {
    width: 60%;
    height: auto;
  }
  .container .form-box,
  .container .info-content {
    width: 100%;
    padding: 40px;
    position: relative;
    height: auto;
  }
  .info-content.Login {
    padding: 40px;
    text-align: center;
    background: linear-gradient(180deg, #1e1e23, #ff2770);
  }
  .info-content h2 {
    font-size: 28px;
  }
  .info-content p {
    font-size: 14px;
  }

  .input-box {
    margin: 8px 0;
  }

  .container .curved-shape {
    display: none;
  }
}

@media screen and (max-width: 768px) {
  .container {
    width: 90%;
  }
}
</style>