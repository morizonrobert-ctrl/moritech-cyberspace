// Moritech Cyberspace - Firebase Client Configuration
// Client-side only - safe to include in frontend code

const firebaseConfig = {
  apiKey: "AIzaSyDhNBEqr8ui54TTpnxQmr49pI_yVfUMHOo",
  authDomain: "moritech-cyberspace.firebaseapp.com",
  databaseURL: "https://moritech-cyberspace-default-rtdb.firebaseio.com",
  projectId: "moritech-cyberspace",
  storageBucket: "moritech-cyberspace.firebasestorage.app",
  messagingSenderId: "336015248357",
  appId: "1:336015248357:web:7376e53fce4f3090d23d0c",
  measurementId: "G-J3VEE4F3BM"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);

// Shortcuts
const auth = firebase.auth();
const db = firebase.firestore();

// Enable offline persistence
db.enablePersistence().catch((err) => {
  if (err.code === 'failed-precondition') {
    console.log('Persistence failed - multiple tabs open');
  }
});

console.log('Moritech Cyberspace - Firebase Ready');