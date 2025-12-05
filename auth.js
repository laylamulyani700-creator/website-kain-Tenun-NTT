// Authentication System
// Initialize default users if not exists
function initializeUsers() {
  if (!localStorage.getItem('users')) {
    const defaultUsers = [
      {
        id: 1,
        username: 'admin',
        password: 'admin123',
        role: 'admin',
        name: 'Administrator',
        email: 'admin@Ntt_tenun.com',
        createdAt: new Date().toISOString()
      },
      {
        id: 2,
        username: 'user',
        password: 'user123',
        role: 'user',
        name: 'User',
        email: 'user@.com',
        createdAt: new Date().toISOString()
      }
    ];
    localStorage.setItem('users', JSON.stringify(defaultUsers));
  }
}

// Get all users
function getUsers() {
  return JSON.parse(localStorage.getItem('users') || '[]');
}

// Save users
function saveUsers(users) {
  localStorage.setItem('users', JSON.stringify(users));
}

// Get current user
function getCurrentUser() {
  const userStr = sessionStorage.getItem('currentUser');
  return userStr ? JSON.parse(userStr) : null;
}

// Set current user
function setCurrentUser(user) {
  if (user) {
    sessionStorage.setItem('currentUser', JSON.stringify(user));
  } else {
    sessionStorage.removeItem('currentUser');
  }
}

// Login function
function login(username, password, role) {
  const users = getUsers();
  const user = users.find(u => 
    u.username === username && 
    u.password === password && 
    u.role === role
  );
  
  if (user) {
    // Remove password from user object before storing
    const { password, ...userWithoutPassword } = user;
    setCurrentUser(userWithoutPassword);
    return { success: true, user: userWithoutPassword };
  } else {
    return { success: false, message: 'Username, password, atau role tidak sesuai!' };
  }
}

// Logout function
function logout() {
  setCurrentUser(null);
  window.location.href = 'login.html';
}

// Check if user is authenticated
function isAuthenticated() {
  return getCurrentUser() !== null;
}

// Check if user is admin
function isAdmin() {
  const user = getCurrentUser();
  return user && user.role === 'admin';
}

// Register new user (for future use)
function register(username, password, name, email, role = 'user') {
  const users = getUsers();
  
  // Check if username already exists
  if (users.find(u => u.username === username)) {
    return { success: false, message: 'Username sudah digunakan!' };
  }
  
  // Check if email already exists
  if (users.find(u => u.email === email)) {
    return { success: false, message: 'Email sudah digunakan!' };
  }
  
  const newUser = {
    id: users.length > 0 ? Math.max(...users.map(u => u.id)) + 1 : 1,
    username,
    password,
    role,
    name,
    email,
    createdAt: new Date().toISOString()
  };
  
  users.push(newUser);
  saveUsers(users);
  
  return { success: true, user: newUser };
}

// Initialize on page load
if (typeof window !== 'undefined') {
  initializeUsers();
  
  // Handle login form submission
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      const role = document.getElementById('role').value;
      const errorMessage = document.getElementById('errorMessage');
      
      // Clear previous error
      errorMessage.classList.remove('show');
      errorMessage.textContent = '';
      
      // Validate inputs
      if (!username || !password || !role) {
        errorMessage.textContent = 'Harap lengkapi semua field!';
        errorMessage.classList.add('show');
        return;
      }
      
      // Attempt login
      const result = login(username, password, role);
      
      if (result.success) {
        // Redirect based on role
        if (result.user.role === 'admin') {
          window.location.href = 'admin.html';
        } else {
          window.location.href = 'user.html';
        }
      } else {
        errorMessage.textContent = result.message;
        errorMessage.classList.add('show');
      }
    });
  }
  
  // Protect admin pages
  if (window.location.pathname.includes('admin.html')) {
    if (!isAuthenticated() || !isAdmin()) {
      window.location.href = 'login.html';
    }
  }
  
  // Protect user pages
  if (window.location.pathname.includes('user.html')) {
    if (!isAuthenticated()) {
      window.location.href = 'login.html';
    }
  }
}

