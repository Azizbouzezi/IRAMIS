<template>
 
  <div class="signup">
    <div class="site-logo">
      <img src="../assets/savv.png" class="logo-image" />
      <div class="logo-text">
        <span class="site-name">IMALTEC</span>
        <span class="site-tagline"> Service après vente</span>
      </div>
      
    </div> 

    <div class="form-container">
      <h2>Inscription</h2>
      <form @submit.prevent ="handleSignup">
        <div class="input-wrapper">
          <i class="bx bx-user icon"></i>
          <input v-model="username" placeholder="Nom d'utilisateur" class="input-field" required />
        </div>
        <div class="input-wrapper">
          <i class="bx bx-envelope icon"></i>
          <input v-model="email" type="email" placeholder="Email" class="input-field" required />
        </div>
        <div class="input-wrapper">
          <i class="bx bx-lock-alt icon"></i>
          <input v-model="password" type="password" placeholder="Mot de passe" class="input-field" required />
        </div>
        <div class="input-wrapper">
          <i class="bx bx-lock icon"></i>
          <input v-model="confirmPassword" type="password" placeholder="Confirmer le mot de passe" class="input-field" required />
        </div>
        <button type="submit" class="submit-btn">S'inscrire</button>
        <p v-if="message" class="message">{{message}}</p>
      </form>
      <span>vous avez deja un compte? </span><router-link to="/login">login</router-link>
    </div>
  </div>
</template>


<script>
import axios from 'axios';

export default {
  name: 'SignUp',
  data() {
    return {
      username: '',
      email: '',
      password: '',
      confirmPassword: '',
      message: '',
    };
  },
  methods: {
  async handleSignup() {
    try {
      const response = await axios.post('http://localhost:8080/backend/signup.php', {
        username: this.username,
        email: this.email,
        password: this.password,
        confirmPassword: this.confirmPassword,
      });
      if (response.data.success) {
        this.username = '';
        this.email = '';
        this.password = '';
        this.confirmPassword = '';
        this.message = response.data.message;
      } else {
        this.message = response.data.message;
      }
    } catch (error) {
     
      this.message = "Erreur lors de l’inscription.";
    }
  },
},
};
</script>

<style >
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

.signup {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  position: relative;
  overflow:hidden;
}
.logo-text{
  display:flex;
  flex-direction:column;
}
.signup::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: url('../assets/1.jpg') no-repeat center center;
  background-size: cover;
  z-index: -1;
}
.site-tagline{
  font-size:14px;
  font-family:"Roboto" , sans-serif;
  font-weight: 400;
  color : #ffffff;
  text-transform:capitalize;
  margin-top:4px;
}
.site-logo {
  position: absolute;
  top: 20px;
  left: 20px;
  display: flex;
  align-items: center;
  font-size: 20px;
  font-weight: 700;
  z-index: 2;
}
.logo-image{
  width:40px;
  height:40px;
  margin-right:8px;

}
/* 
.site-logo .logo-icon {
  font-size: 33px;
  margin-right: 6px;
  color: #dbdbdb;
  transition: transform 0.3s ease, color 0.3s ease;
}

.site-logo:hover .logo-icon {
  transform: rotate(360deg);
} */

.site-name {
  font-size: 20px;
  font-family: "Roboto", sans-serif;
  font-weight: 800;
  color: #ffffff;
  text-transform: uppercase;
  letter-spacing: 2px;
  
}

.form-container {
  background: rgba(255, 255, 255, 0.9);
  padding: 60px 40px;
  border-radius: 8px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  width: 100%;
  max-width: 400px;
  text-align: center;
  position: relative;
  z-index: 1;
}

.form-container h2 {
  margin-bottom: 20px;
  color: #333;
  font-size: 24px;
}

.input-wrapper {
  position: relative;
  width: 100%;
}

.icon {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #333;
  font-size: 18px;
}

.input-field {
  width: 100%;
  padding: 12px 12px 12px 40px;
  margin: 10px 0;
  border: 1px solid transparent;
  border-radius: 5px;
  font-size: 16px;
  background: transparent;
  transition: all 0.5s;
}

.input-field:focus {
  outline: none;
  border-color: black;
}

.submit-btn {
  width: 100%;
  padding: 12px;
  background: black;
  color: #fff;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
  transition: all 400ms;
  margin-bottom: 8px;
}

.submit-btn:hover {
  background: #2b2b2b;
  transform: scale(1.03);
}

.message {
  margin-top: 15px;
  font-size: 14px;
  color: #e63946;
}

.message.success {
  color: #38b000;
}

/* Responsive Styles */
@media (max-width: 768px) {
  .form-container {
    padding: 30px 20px;
    max-width: 350px;
  }

  .site-logo {
    font-size: 18px;
    top: 10px;
    left: 10px;
  }

  .site-name {
    font-size: 28px;
  }

  .input-field {
    font-size: 14px;
  }

  .submit-btn {
    font-size: 14px;
  }
}

@media (max-width: 480px) {
  .site-name {
    font-size: 22px;
    text-align: center;
  }

  .form-container {
    width: 90%;
    padding: 20px;
    max-width: 100%;
  }

  .submit-btn {
    font-size: 14px;
  }
}
</style>
