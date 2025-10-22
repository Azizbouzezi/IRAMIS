<template>
  <div class="site-logo">
      <img src="../assets/savv.png" class="logo-image" />
      <div class="logo-text">
        <span class="site-name1">IMALTEC</span>
        <span class="site-tagline1"> Service après vente</span>
      </div>
      
    </div> 
  <div class="expert-reclamations-container">
    <button @click="logout" class="logout-btn">Logout</button>
    <h1 class="header">Gestion des Réclamations</h1>
    <table class="reclamations-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Utilisateur</th>
          <th>Email</th>
          <th>Objet</th>
          <th>Description</th>
          <th>Fichier</th>
          <th>Status</th>
          <th>Actions</th>
          <th>Supprimer</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(reclamation, index) in reclamations" :key="reclamation.id">
          <td>{{ index + 1 }}</td>
          <td>{{ reclamation.username }}</td>
          <td>{{ reclamation.email }}</td>
          <td>{{ reclamation.objet_reclamation }}</td>
          <td>{{ reclamation.description }}</td>
          <td>
            <a
              v-if="reclamation.fichier"
              :href="getFileUrl(reclamation.fichier)"
              target="_blank"
              class="download-link"
            >
              Télécharger
            </a>
            <span v-else>Aucun fichier</span>
          </td>
          <td class="status-cell">
            <span
              v-if="reclamation.reviewed"
              class="status-resolved"
              >✔ Résolue</span
            >
            <span v-else class="status-pending">En attente</span>
          </td>
          <td>
            <button
              @click="viewDetails(reclamation)"
              class="view-btn"
            >
              {{ reclamation.reviewed ? "Modifier Réponse" : "Voir" }}
            </button>
          </td>
          <td>
            <button @click="deleteReclamation(reclamation.id)" class="delete-btn">
              Supprimer
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="selectedReclamation" class="modal">
      <div class="modal-content">
        <button @click="closeModal" class="close-modal">&times;</button>

        <h2>Détails de la Réclamation</h2>
        <p><strong>Utilisateur :</strong> {{ selectedReclamation.username }}</p>
        <p><strong>Email :</strong> {{ selectedReclamation.email }}</p>
        <p><strong>Objet :</strong> {{ selectedReclamation.objet_reclamation }}</p>
        <p><strong>Description :</strong> {{ selectedReclamation.description }}</p>
        <p>
          <strong>Fichier :</strong>
          <a
            v-if="selectedReclamation.fichier"
            :href="getFileUrl(selectedReclamation.fichier)"
            target="_blank"
            class="download-link"
          >
            Télécharger
          </a>
          <span v-else>Aucun fichier</span>
        </p>

        <hr />

        <h3>{{ selectedReclamation.reviewed ? "Modifier la Réponse" : "Répondre à la Réclamation" }}</h3>
        <form @submit.prevent="submitResponse">
          <div class="form-group">
            <label for="reponseTexte">Texte de la Réponse</label>
            <textarea
              v-model="selectedReclamation.reponseTexte"
              id="reponseTexte"
              class="form-control"
              rows="5"
              placeholder="Décrivez les étapes de la solution..."
            ></textarea>
          </div>

          <div class="form-group">
            <label for="reponseFichier">Méthode de solution</label>
            <input
              type="file"
              id="reponseFichier"
              class="form-control"
              @change="handleFileChange"
            />
          </div>

          <button type="submit" class="submit-btn">
            {{ selectedReclamation.reviewed ? "Modifier la Réponse" : "Soumettre" }}
          </button>
          <p v-if="responseMessage" :class="['response-message', responseMessageClass]">
            {{ responseMessage }}
          </p>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ExpertReclamations",
  data() {
    return {
      reclamations: [],
      selectedReclamation: null,
      reponseFichier: null,
      responseMessage: "",
      responseMessageClass: "",
    };
  },
  methods: {
    async updateResponse() {
      const formData = new FormData();
      formData.append("id", this.selectedReclamation.id);
      formData.append("reponseTexte", this.selectedReclamation.reponseTexte || "");
      if (this.reponseFichier) {
        formData.append("reponseFichier", this.reponseFichier);
      }

      try {
        const response = await fetch("http://localhost:8080/backend/update_reclamation.php", {
          method: "POST",
          body: formData,
          credentials: "include",
        });

        const result = await response.json();
        if (result.status === "success") {
          this.responseMessage = result.message;
          this.responseMessageClass = "success";
          this.fetchReclamations(); // Reload the reclamations
        } else {
          this.responseMessage = result.message;
          this.responseMessageClass = "error";
        }
      } catch (error) {
        console.error("Erreur réseau:", error);
        this.responseMessage = "Erreur réseau lors de la mise à jour.";
        this.responseMessageClass = "error";
      }
    },

    async fetchReclamations() {
      try {
        const response = await fetch(
          "http://localhost:8080/backend/get_reclamation.php",
          {
            method: "GET",
            credentials: "include",
          }
        );
        const result = await response.json();
        if (result.status === "success") {
          this.reclamations = result.data.map((reclamation) => ({
            ...reclamation,
            reviewed: reclamation.reviewed || false,
          }));
        } else {
          console.error("Erreur lors de la récupération des réclamations:", result.message);
        }
      } catch (error) {
        console.error("Erreur réseau:", error);
      }
    },

    viewDetails(reclamation) {
      this.selectedReclamation = { ...reclamation, reponseTexte: reclamation.reponse_texte || "" };
    },

    handleFileChange(event) {
      this.reponseFichier = event.target.files[0];
    },

    async submitResponse() {
      if (!this.selectedReclamation.reponseTexte && !this.reponseFichier) {
        this.responseMessage = "Veuillez fournir une réponse (texte ou fichier).";
        this.responseMessageClass = "error";
        return;
      }

      const formData = new FormData();
      formData.append("id", this.selectedReclamation.id);
      formData.append("reponseTexte", this.selectedReclamation.reponseTexte || "");
      if (this.reponseFichier) {
        formData.append("reponseFichier", this.reponseFichier);
      }
      try {
        const response = await fetch(
          "http://localhost:8080/backend/answer_reclamation.php",
          {
            method: "POST",
            body: formData,
            credentials: "include",
          }
        );

        const result = await response.json();
        if (result.status === "success") {
          this.responseMessage = result.message;
          this.responseMessageClass = "success";
          const updatedReclamation = this.reclamations.find(
            (rec) => rec.id === this.selectedReclamation.id
          );
          if (updatedReclamation) {
            updatedReclamation.reviewed = true;
          }
          this.selectedReclamation.reviewed = true;
          this.fetchReclamations();
        } else {
          this.responseMessage = result.message;
          this.responseMessageClass = "error";
        }
      } catch (error) {
        console.error("Erreur réseau:", error);
        this.responseMessage = "Erreur réseau lors de la soumission.";
        this.responseMessageClass = "error";
      }
    },

    async deleteReclamation(id) {
  const confirmation = confirm("Êtes-vous sûr de vouloir supprimer cette réclamation ?");
  if (confirmation) {
    try {
      const response = await fetch("http://localhost:8080/backend/delete_reclamation.php", {
        method: "POST",
        body: JSON.stringify({ id }),
        headers: {
          'Content-Type': 'application/json',
        },
        credentials: "include",
      });
      const rawResponse = await response.text();
      

      if (response.ok) {
        try {
          const result = JSON.parse(rawResponse);
          if (result.status === "success") {
            alert(result.message);
            this.fetchReclamations(); //treloadi reclamations
          } else {
            alert(result.message);
          }
        } catch (jsonError) {
          console.error("Failed to parse JSON response:", jsonError);
          alert("Erreur dans la réponse du serveur.");
        }
      } else {
        console.error("Erreur de réseau:", rawResponse);
        alert("Erreur de réseau lors de la suppression.");
      }
    } catch (error) {
      console.error("Erreur réseau:", error);
      alert("Erreur lors de la suppression de la réclamation.");
    }
  }
}

,

    closeModal() {
      this.selectedReclamation = null;
      this.responseMessage = "";
      this.reponseFichier = null;
    },

    getFileUrl(fileName) {
      return `http://localhost:8080/backend/uploads/${fileName}`;
    },

    async logout() {
      await fetch("http://localhost:8080/backend/logout.php", { method: "GET", credentials: "include" });
      this.$router.push("/login");
    },
  },

  mounted() {
    this.fetchReclamations();
  },
};
</script>

<style scoped>
.delete-btn {
  background-color: #dc3545;
  color: white;
  padding: 8px 12px;
  border: none;
  cursor: pointer;
  border-radius: 4px;
}

.delete-btn:hover {
  background-color: #c82333;
}

.logout-btn {
  position: absolute;
  top: 20px;
  right: 20px;
  padding: 10px;
  background-color: #000000;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.logout-btn:hover {
  background-color: #383838;
}

.status-cell {
  text-align: center;
}

.status-tick {
  color: black;
  font-size: 1.2rem;
}

.status-pending {
  color: #dc3545;
}

.view-btn:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}

.expert-reclamations-container {
  padding: 20px;
  font-family: Arial, sans-serif;
}

.header {
  text-align: center;
  font-size: 2rem;
  margin-bottom: 20px;
  color: #2c3e50;
}

.reclamations-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

.reclamations-table th,
.reclamations-table td {
  border: 1px solid #ddd;
  padding: 10px;
  text-align: left;
}

.reclamations-table th {
  background-color: #f4f4f4;
}

.download-link {
  color: #007bff;
  text-decoration: none;
}

.download-link:hover {
  text-decoration: underline;
}

.view-btn {
  background-color: #000000;
  color: white;
  padding: 8px 12px;
  border: none;
  cursor: pointer;
  border-radius: 4px;
}

.view-btn:hover {
  background-color: #303131;
}

.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background-color: #fff;
  padding: 20px;
  border-radius: 10px;
  width: 90%;
  max-width: 600px;
  position: relative;
}

.close-modal {
  position: absolute;
  top: 10px;
  right: 10px;
  font-size: 20px;
  background: none;
  border: none;
  cursor: pointer;
}

.form-group {
  margin-bottom: 15px;
}

.form-control {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.submit-btn {
  background-color: #000000;
  color: white;
  padding: 10px 20px;
  border: none;
  cursor: pointer;
  border-radius: 5px;
}

.submit-btn:hover {
  background-color: #2b2b2b;
}

.response-message {
  margin-top: 10px;
}

.response-message.success {
  color: #28a745;
}

.response-message.error {
  color: #dc3545;
}
</style>
