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
      <h2>Connexion</h2>
      <form @submit.prevent="handleLogin">
        <div class="input-wrapper">
          <i class="bx bx-envelope icon"></i>
          <input
            v-model="email"
            type="email"
            placeholder="Email"
            class="input-field"
            required
          />
        </div>
        <div class="input-wrapper">
          <i class="bx bx-lock-alt icon"></i>
          <input
            v-model="password"
            type="password"
            placeholder="Mot de passe"
            class="input-field"
            required
          />
        </div>
        <button type="submit" class="submit-btn" :disabled="isLoading">
          Se connecter
        </button>
      </form>
      <span>Vous n'avez pas un compte? </span>
      <router-link to="/signup">S'inscrire</router-link>
      <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
      <p v-if="successMessage" class="success">{{ successMessage }}</p>
    </div>
  </div>
</template>

<script>
export default {
  name: "LogIn",
  data() {
    return {
      email: "",
      password: "",
      errorMessage: "",
      successMessage: "",
      isLoading: false,
    };
  },
  methods: {
    async handleLogin() {
      this.isLoading = true;
      this.errorMessage = "";
      this.successMessage = "";

      try {
        const response = await fetch(
          "http://localhost:8080/backend/login.php",
          {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
            },
            credentials: "include", 
            body: JSON.stringify({
              email: this.email,
              password: this.password,
            }),
          }
        );

        const result = await response.json();
        this.isLoading = false;

        if (result.status === "success") {
          this.successMessage = result.message;
          this.errorMessage = "";
          const sessionResponse = await fetch(
            "http://localhost:8080/backend/getsession.php",
            {
              method: "GET",
              credentials: "include",
            }
          );

          const sessionResult = await sessionResponse.json();
          if (sessionResult.status === "success") {
            if (sessionResult.user_type === "expert") {
              this.$router.push("/expert");
            } else {
              this.$router.push("/HomePage");
            }
          } else {
            this.errorMessage = "Session invalide. Veuillez vous reconnecter.";
          }
        } else {
          this.errorMessage = result.message;
          this.successMessage = "";
        }
      } catch (error) {
        this.isLoading = false;
        this.errorMessage = "Une erreur est survenue, veuillez réessayer.";
        this.successMessage = "";
      }
    },
  },
};
</script>

<style scoped>
.error {
  color: red;
}
.success {
  color: green;
}
.submit-btn:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}
p {
  margin-top: 10px;
}
</style>
