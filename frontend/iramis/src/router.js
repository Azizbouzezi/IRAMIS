import { createRouter, createWebHistory } from "vue-router";
import login from "./pages/login.vue";
import signup from "./pages/signup.vue";
import HomePage from "./pages/HomePage.vue";
import FormulaireReclamation from "./pages/FormulaireReclamation.vue";
import ExpertReclamations from "./pages/ExpertReclamations.vue";
import StatReclamation from "./pages/StatReclamation.vue";

const routes = [
  {path : "/" , component : signup },
  { path: "/signup", component: signup },
  { path: "/login", component: login },
  {
    path: "/HomePage",
    component: HomePage,
    meta: { requiresAuth: true, allowedRoles: ["user"] },
  },
  {
    path: "/Reclamation",
    component: FormulaireReclamation,
    meta: { requiresAuth: true, allowedRoles: ["user"] },
  },
  {
    path: "/expert",
    component: ExpertReclamations,
    meta: { requiresAuth: true, allowedRoles: ["expert"] },
  },
  {
    path: "/stat",
    component: StatReclamation,
    meta: { requiresAuth: true, allowedRoles: ["user"] },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach(async (to, from, next) => {

  if (to.matched.some((record) => record.meta.requiresAuth)) {
    try {
      const response = await fetch("http://localhost:8080/backend/getsession.php", {
        method: "GET",
        credentials: "include",
      });

      const result = await response.json();

      if (result.status === "success") {
        const userType = result.user_type;

    
        if (to.meta.allowedRoles.includes(userType)) {
          next();
        } else {
       
          next("/login"); 
        }
      } else {
     
        next("/login");
      }
    } catch (error) {
      console.error("Erreur lors de la vérification de session :", error);
      next("/login"); 
    }
  } else {
    try {
      const response = await fetch("http://localhost:8080/backend/getsession.php", {
        method: "GET",
        credentials: "include",
      });

      const result = await response.json();

      if (result.status === "success") {
        next("/HomePage");
      } else {
        next(); 
      }
    } catch (error) {
      console.error("Erreur lors de la vérification de session :", error);
      next(); 
    }
  }
});

export default router;
