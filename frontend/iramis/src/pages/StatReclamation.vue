<template>
  <div class="site-logo">
      <img src="../assets/savv.png" class="logo-image" />
      <div class="logo-text">
        <span class="site-name1">IMALTEC</span>
        <span class="site-tagline1"> Service après vente</span>
      </div>
      
    </div> 
    <div class="stat-reclamations-container">
      <h1 class="header">Statistiques de Vos Réclamations</h1>
      <div class="stats-overview">
        <div class="stat-card">
          <i class="fas fa-clipboard-list stat-icon total"></i>
          <div>
            <h3>Total des Réclamations</h3>
            <p>{{ stats.total }}</p>
          </div>
        </div>
        <div class="stat-card">
          <i class="fas fa-check-circle stat-icon resolved"></i>
          <div>
            <h3>Réclamations Résolues</h3>
            <p>{{ stats.resolues }}</p>
          </div>
        </div>
        <div class="stat-card">
          <i class="fas fa-hourglass-half stat-icon pending"></i>
          <div>
            <h3>Réclamations en Attente</h3>
            <p>{{ stats.enAttente }}</p>
          </div>
        </div>
      </div>
  
      <h2 class="sub-header">Détails de Vos Réclamations</h2>
      <div class="reclamations-list">
        <div
          v-for="(reclamation, index) in reclamations"
          :key="reclamation.id"
          class="reclamation-card"
        >
          <div class="reclamation-header">
            <span class="reclamation-index">#{{ index + 1 }}</span>
            <h3 class="reclamation-objet">{{ reclamation.objet_reclamation }}</h3>
          </div>
          <div class="reclamation-status">
            <span
              v-if="reclamation.reviewed === 1"
              class="status-badge resolved"
              >Résolue</span
            >
            <span v-else class="status-badge pending">En attente</span>
          </div>
          <div v-if="reclamation.reviewed === 1" class="reclamation-details">
            <p><strong>Réponse de l'expert :</strong> {{ reclamation.reponse_texte || 'Aucune réponse' }}</p>
            <p>
              <strong>Fichier de Réponse :</strong>
              <br><a
                v-if="reclamation.reponse_fichier"
                :href="getFileUrl(reclamation.reponse_fichier)"
                target="_blank"
                class="download-link"
              >
                Télécharger
              </a>
              <br><img
                v-if="reclamation.reponse_fichier"
                :src="getFileUrl(reclamation.reponse_fichier)"
                alt="Image de Réponse"
                class="response-image"
              />
              <span v-else>Aucun fichier</span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: "StatReclamation",
    data() {
      return {
        stats: {
          total: 0,
          resolues: 0,
          enAttente: 0,
        },
        reclamations: [],
      };
    },
    methods: {
      async fetchStats() {
        try {
          const response = await fetch(
            "http://localhost:8080/backend/get_stat_reclamation.php",
            { method: "GET", credentials: "include" }
          );
          const result = await response.json();
          if (result.status === "success") {
            this.stats = {
              total: result.data.total || 0,
              resolues: result.data.resolues || 0,
              enAttente: result.data.enAttente || 0,
            };
            this.reclamations = result.data.reclamations || [];
          } else {
            console.error("Erreur lors de la récupération des stats :", result.message);
          }
        } catch (error) {
          console.error("Erreur réseau :", error);
        }
      },
      getFileUrl(fileName) {
        return `http://localhost:8080/backend/uploads/responses/${fileName}`;
      },
    },
    mounted() {
      this.fetchStats();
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
  .stat-reclamations-container {
    padding: 30px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f7f7f7;
    border-radius: 10px;
  }
  
  .header {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 30px;
    color: #000000;
    font-weight: bold;
    text-transform: uppercase;
  }
  .stats-overview {
    display: flex;
    justify-content: space-evenly;
    margin-bottom: 40px;
  }
  
  .stat-card {
    display: flex;
    align-items: center;
    background-color: #ffffff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    width: 30%;
    transition: all 0.3s ease-in-out;
    transform: scale(1);
  }
  
  .stat-card:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  }
  
  .stat-icon {
    font-size: 2.8rem;
    margin-right: 20px;
    transition: all 0.3s ease-in-out;
  }
  
  .stat-icon.total {
    color: #000000;
  }
  
  .stat-icon.resolved {
    color: #28a745;
  }
  
  .stat-icon.pending {
    color: #dc3545;
  }
  
  .stat-card h3 {
    margin: 0;
    font-size: 1.4rem;
    color: #000000;
    font-weight: 500;
  }
  
  .stat-card p {
    margin: 5px 0 0;
    font-size: 1.8rem;
    color: #000000;
    font-weight: 700;
  }
  .sub-header {
    margin-top: 40px;
    font-size: 1.8rem;
    color: #000000;
    font-weight: bold;
    border-bottom: 2px solid #34495e;
    padding-bottom: 10px;
  }
  
  .reclamations-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
  }
  
  .reclamation-card {
    background-color: #ffffff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    border-left: 5px solid #2c3e50;
    transition: all 0.3s ease-in-out;
  }
  
  .reclamation-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
  }
  
  .reclamation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
  }
  
  .reclamation-index {
    font-size: 1.3rem;
    color: #7f8c8d;
  }
  
  .reclamation-objet {
    font-size: 1.6rem;
    color: #000000;
    font-weight: bold;
  }
  
  .reclamation-status {
    margin-bottom: 15px;
  }
  
  .status-badge {
    display: inline-block;
    padding: 7px 15px;
    border-radius: 30px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .status-badge.resolved {
    background-color: #28a745;
    color: #ffffff;
  }
  
  .status-badge.pending {
    background-color: #dc3545;
    color: #ffffff;
  }
  
  .reclamation-details p {
    margin: 5px 0;
  }
  
  .download-link {
    color: #007bff;
    text-decoration: none;
  }
  
  .download-link:hover {
    text-decoration: underline;
  }
  
  .response-image {
    margin-top: 10px;
    max-width: 100%;
    max-height: 300px;
    object-fit: contain;
  }
  </style>
  