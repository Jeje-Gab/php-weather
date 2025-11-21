import axios from 'axios';

const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

const api = axios.create({
  baseURL: API_BASE_URL,
  timeout: 15000,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

export const searchCep = async (cep) => {
  const response = await api.get(`/cep/${cep}`);
  return response.data;
};

export const searchWeather = async (city, cep = null) => {
  const response = await api.post('/weather/search', { city, cep });
  return response.data;
};

export const saveWeather = async (weatherData) => {
  const response = await api.post('/weather/save', weatherData);
  return response.data;
};

export const getWeatherHistory = async () => {
  const response = await api.get('/weather/history');
  return response.data;
};

export const compareWeather = async (cityA, cityB) => {
  const response = await api.get('/weather/compare', {
    params: { city_a: cityA, city_b: cityB },
  });
  return response.data;
};

export const getCities = async () => {
  const response = await api.get('/weather/cities');
  return response.data;
};

export default api;
