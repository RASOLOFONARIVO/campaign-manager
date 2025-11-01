import api from "./api";

const login = (credentials) => {
  console.log('Tentative de connexion avec les identifiants :', credentials);
  return api.post('/login', credentials);
};

const logout = () => {
  return api.post('/logout');
};

const getUser = () => {
  return api.get('/user');
};

const authService = { login, logout, getUser };

export default authService;
