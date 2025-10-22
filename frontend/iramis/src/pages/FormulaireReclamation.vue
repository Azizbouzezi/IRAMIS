<template>
  <div class="site-logo">
      <img src="../assets/savv.png" class="logo-image" />
      <div class="logo-text">
        <span class="site-name1">IMALTEC</span>
        <span class="site-tagline1"> Service après vente</span>
      </div>
      
    </div> 
  <div class="reclamation-form-container">
    <div class="reclamation-form">
      <h2>Soumettre une réclamation</h2>
      <form @submit.prevent="handleSubmit">
        <div class="input-wrapper">
          <label for="objet"> Objet de la réclamation</label>
          <input v-model="objet" type="text" id="objet" placeholder="Ex: Problème avec le produit" required />
        </div>

        <div class="input-wrapper">
          <label for="description"> Description</label>
          <textarea
            v-model="description"
            id="description"
            placeholder="Décrivez votre problème en détail"
            rows="8"
            required
          ></textarea>
        </div>

        <div class="input-wrapper file-input">
          <label for="fichier">📎 Ajouter un fichier (optionnel)</label>
          <input type="file" @change="handleFileChange" id="fichier" />
        </div>

        <button type="submit" class="submit-btn" :disabled="isSubmitting">
          {{ isSubmitting ? 'Envoi en cours...' : ' Soumettre' }}
        </button>
      </form>

      <p v-if="message" :class="['message', messageClass]">{{ message }}</p>
      <button @click="goBack" class="return-btn">Retour</button>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      objet: '',
      description: '',
      fichier: null,
      isSubmitting: false,
      message: '',
      messageClass: '',
    };
  },
  methods: {
    goBack() {
      this.$router.go(-1);  
    },
    handleFileChange(event) {
      this.fichier = event.target.files[0];
    },
    async handleSubmit() {
      this.isSubmitting = true;
      const formData = new FormData();
      formData.append('objet', this.objet);
      formData.append('description', this.description);
      if (this.fichier) {
        formData.append('fichier', this.fichier);
      }

      try {
        const response = await fetch('http://localhost:8080/backend/submit_reclamation.php', {
          method: 'POST',
          body: formData,
          credentials:'include',
        });
        const result = await response.json();
        this.isSubmitting = false;

        if (result.status === 'success') {
          this.message = result.message;
          this.messageClass = 'success';
          this.objet = '';
          this.description = '';
          this.fichier = null;
        } else {
          this.message = result.message;
          this.messageClass = 'error';
        }
      } catch (error) {
        this.isSubmitting = false;
        this.message = 'Une erreur est survenue. Veuillez réessayer.';
        this.messageClass = 'error';
      }
    },
  },
};
</script>

<style scoped>
.site-name1{
  font-size: 20px;
  font-family: "Roboto", sans-serif;
  font-weight: 800;
  color: #000000;
  text-transform: uppercase;
  letter-spacing: 2px;
  
}
.site-tagline1{
  font-size:14px;
  font-family:"Roboto" , sans-serif;
  font-weight: 400;
  color : #000000;
  text-transform:capitalize;
  margin-top:4px;
}
.return-btn {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background-color: #000000;
  color: white;
  padding: 12px 20px;
  font-size: 1rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  z-index: 100;
}

.return-btn:hover {
  background-color: #363636;
}

.reclamation-form-container {
  display: flex;
  justify-content: center;
  align-items: center;
  background-image: url('../assets/test.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  min-height: 100vh;
  background-color: #f9f9f9;
  padding: 20px;
}

.reclamation-form {
  background: white;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  border-radius: 8px;
  padding: 30px;
  width: 100%;
  max-width: 500px;
  text-align: center;
}

h2 {
  margin-bottom: 20px;
  font-size: 1.8rem;
  color: #333;
}

.input-wrapper {
  margin-bottom: 20px;
  text-align: left;
}

label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #555;
}

input,
textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 1rem;
  color: #333;
  transition: border-color 0.3s ease;
}

input:focus,
textarea:focus {
  border-color: #000000;
  outline: none;
}

textarea {
  resize: none;
}

.file-input input {
  border: none;
  background-color: #f1f1f1;
  padding: 5px;
  font-size: 0.9rem;
}

.submit-btn {
  background-color: #000000;
  color: white;
  padding: 12px 20px;
  font-size: 1rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.submit-btn:hover {
  background-color: #363636;
}

.submit-btn:disabled {
  background-color: #ddd;
  cursor: not-allowed;
}

.message {
  margin-top: 20px;
  font-weight: 600;
  text-align: center;
}

.success {
  color: green;
}

.error {
  color: red;
}
</style>
