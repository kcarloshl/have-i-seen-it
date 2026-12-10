// Import the functions you need from the SDKs you need
import { initializeApp } from "https://www.gstatic.com/firebasejs/13.5.0/firebase-app.js";
// TODO: Add SDKs for Firebase products that you want to use
// https://firebase.google.com/docs/web/setup#available-libraries

import { getAuth } from "https://www.gstatic.com/firebasejs/13.5.0/firebase-auth.js";

// Your web app's Firebase configuration
const firebaseConfig = {
    apiKey: "AIzaSyAyU404iKhKL24MHs0Mo0VGhQus0vpt1q0",
    authDomain: "have-i-seen-it-50046.firebaseapp.com",
    projectId: "have-i-seen-it-50046",
    storageBucket: "have-i-seen-it-50046.firebasestorage.app",
    messagingSenderId: "995508226967",
    appId: "1:995508226967:web:2c1dd65fb1a757d3a612d2"
};

// Initialize Firebase
export const app = initializeApp(firebaseConfig);

//incializa o "app" e cria variavel para outros arquivos
export const auth = getAuth(app);