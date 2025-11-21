import { useState } from 'react';
import { searchCep, searchWeather, saveWeather } from '../services/api';

const WeatherSearch = () => {
  const [cep, setCep] = useState('');
  const [city, setCity] = useState('');
  const [loading, setLoading] = useState(false);
  const [weather, setWeather] = useState(null);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  const handleCepSearch = async () => {
    if (!cep || cep.length < 8) {
      setError('Por favor, insira um CEP válido (8 dígitos)');
      return;
    }

    setLoading(true);
    setError('');

    try {
      const response = await searchCep(cep);
      if (response.success) {
        setCity(response.data.city);
      } else {
        setError('CEP não encontrado');
      }
    } catch (err) {
      setError('Erro ao buscar dados do CEP: ' + (err.response?.data?.message || err.message));
    } finally {
      setLoading(false);
    }
  };

  const handleWeatherSearch = async () => {
    if (!city) {
      setError('Por favor, insira o nome da cidade');
      return;
    }

    setLoading(true);
    setError('');
    setSuccess('');

    try {
      const response = await searchWeather(city, cep || null);
      if (response.success) {
        setWeather(response.data);
      } else {
        setError('Dados meteorológicos não encontrados');
      }
    } catch (err) {
      setError('Erro ao buscar dados meteorológicos: ' + (err.response?.data?.message || err.message));
    } finally {
      setLoading(false);
    }
  };

  const handleSaveWeather = async () => {
    if (!weather) return;

    setLoading(true);
    setError('');
    setSuccess('');

    try {
      const response = await saveWeather(weather);
      if (response.success) {
        setSuccess('Dados salvos com sucesso!');
      }
    } catch (err) {
      setError('Erro ao salvar dados: ' + (err.response?.data?.message || err.message));
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="card">
      <h2>Buscar Previsão do Tempo</h2>

      {error && <div className="error">{error}</div>}
      {success && <div className="success">{success}</div>}

      <div className="form-group">
        <label htmlFor="cep">CEP</label>
        <input
          id="cep"
          type="text"
          value={cep}
          onChange={(e) => setCep(e.target.value)}
          placeholder="Digite o CEP (ex: 01310100)"
          maxLength="8"
        />
        <button
          className="btn-primary"
          onClick={handleCepSearch}
          disabled={loading}
          style={{ marginTop: '10px' }}
        >
          {loading ? 'Buscando...' : 'Buscar CEP'}
        </button>
      </div>

      <div className="form-group">
        <label htmlFor="city">Cidade</label>
        <input
          id="city"
          type="text"
          value={city}
          onChange={(e) => setCity(e.target.value)}
          placeholder="Digite o nome da cidade"
        />
      </div>

      <div className="button-group">
        <button
          className="btn-primary"
          onClick={handleWeatherSearch}
          disabled={loading || !city}
        >
          {loading ? 'Buscando...' : 'Buscar Clima'}
        </button>
        {weather && (
          <button
            className="btn-success"
            onClick={handleSaveWeather}
            disabled={loading}
          >
            Salvar Dados
          </button>
        )}
      </div>

      {weather && (
        <div className="weather-display">
          <div className="weather-card">
            <h2>{weather.city_name}</h2>
            <p className="location">
              {weather.state && `${weather.state}, `}
              {weather.country}
            </p>
            {weather.weather_icon && (
              <img
                src={weather.weather_icon}
                alt="Weather icon"
                className="weather-icon"
              />
            )}
            <div className="temperature">{weather.temperature}°C</div>
            <p>{weather.description}</p>

            <div className="weather-details">
              <div className="weather-detail-item">
                <label>Sensação</label>
                <div className="value">{weather.feels_like}°C</div>
              </div>
              <div className="weather-detail-item">
                <label>Umidade</label>
                <div className="value">{weather.humidity}%</div>
              </div>
              <div className="weather-detail-item">
                <label>Vento</label>
                <div className="value">{weather.wind_speed} km/h</div>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default WeatherSearch;
