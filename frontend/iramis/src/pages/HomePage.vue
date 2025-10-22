<template>
  <div class="site-logo">
      <img src="../assets/savv.png" class="logo-image" />
      <div class="logo-text">
        <span class="site-name1">IMALTEC</span>
        <span class="site-tagline1"> Service après vente</span>
      </div>
      
    </div> 
    <div class="home-container">
    <h2>Bienvenue {{ username }} !</h2>
    <div class="main-container">
       <router-link to="/reclamation" style="text-decoration: none; color: inherit;"><div class="container1" >
            <h4>Soumettre une reclamation</h4>
            <p>Cliquez ici pour nous faire part de votre problème. Nous y répondrons rapidement.</p>
        </div></router-link> 
        <router-link to="/Stat" style="text-decoration: none; color: inherit;"><div class="container1">
            <h4>Status des demandes</h4>
            <p>Cliquez ici pour suivre l'avancement de vos réclamations en temps réel.  </p>
        </div></router-link>
        <div class="container1">
            <h4>Support en direct</h4>
            <p>bientot disponible</p>
        </div>
        <div class="container1">
            <h4>FAQ et documents utiles</h4>
            <p>Découvrez nos "Documents disponibles" pour accéder à des ressources et informations essentielles.</p>
        </div>
        
    </div>
    <button @click="logout" class="logout-btn">Se déconnecter</button>
</div>
</template>

<script>
export default {
  name: 'HomePage',
  data() {
    return {
      username: 'invité',
    };
  },
  async mounted() {
    try {
      const response = await fetch('http://localhost:8080/backend/getsession.php', {
        credentials: 'include',
      });
      const result = await response.json();
      if (result.status === 'success') {
        this.username = result.username;
      }
    } catch (error) {
      console.error('Failed to fetch session:', error);
    }
  },
  methods: {
    async logout() {
      try {
        const response = await fetch('http://localhost:8080/backend/logout.php', {
          method: 'POST',
          credentials: 'include',
        });
        const result = await response.json();
        if (result.status === 'success') {
          // Redirect to login page
          this.$router.push('/login');
        } else {
          console.error('Logout failed');
        }
      } catch (error) {
        console.error('Failed to logout:', error);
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
.logout-btn {
  position: fixed;
  top: 20px;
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

.logout-btn:hover {
  background-color: #2a2a2a;
}

.home-container {
  background: url('../assets/est.jpg') no-repeat center center;
  background-size: cover;
  height: 100vh; 
  overflow:hidden;
}
.container1 router-link {
  text-decoration: none;
  color: inherit; 
}

.container1 router-link:hover {
  text-decoration: none;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  
}
body{
    height:100vh;
    margin:0;
    
}

h2 {
  text-align: center;
  margin: 20px 0;
  font-family: 'Roboto', sans-serif;
  color: #333;
}

h3 {
  text-align: center;
  font-size: 22px;
  margin-bottom: 30px;
}

.main-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 20px;
  

}

.container1 {
  background-color: rgba(249, 249, 249, 0.9); 
  padding: 20px 40px;
  border-radius: 8px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 600px;
  text-align: center;
  transition: all 0.3s ease;
}

.container1 h4 {
  font-size: 24px;
  margin-bottom: 10px;
  color: #333;
}

.container1 p {
  font-size: 16px;
  color: #555;
  margin-bottom: 10px;
}

.container1:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
}

.container1:active {
  transform: translateY(2px);
}

@media (max-width: 768px) {
  .container1 {
    padding: 15px 30px;
  }

  .container1 h4 {
    font-size: 20px;
  }

  .container1 p {
    font-size: 14px;
  }
}

</style>
