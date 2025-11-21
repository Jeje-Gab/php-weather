import { useState } from 'react';
import { compareWeather } from '../services/api';

const WeatherComparison = () => {
  const [cityA, setCityA] = useState('');
  const [cityB, setCityB] = useState('');
  const [loading, setLoading] = useState(false);
  const [comparison, setComparison] = useState(null);
  const [error, setError] = useState('');

  const handleCompare = async () => {
    if (!cityA || !cityB) {
      setError('Por favor, insira o nome de ambas as cidades');
      return;
    }

    setLoading(true);
    setError('');
    setComparison(null);

    try {
      const response = await compareWeather(cityA, cityB);
      if (response.success) {
        setComparison(response.data);
      } else {
        setError('Não foi possível buscar os dados para comparação');
      }
    } catch (err) {
      setError('Erro ao comparar clima: ' + (err.response?.data?.message || err.message));
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="card">
      <h2>Comparar Clima Entre Cidades</h2>

      {error && <div className="error">{error}</div>}

      <div className="form-group">
        <label htmlFor="cityA">Primeira Cidade</label>
        <input
          id="cityA"
          type="text"
          value={cityA}
          onChange={(e) => setCityA(e.target.value)}
          placeholder="ex: Chapecó"
        />
      </div>

      <div className="form-group">
        <label htmlFor="cityB">Segunda Cidade</label>
        <input
          id="cityB"
          type="text"
          value={cityB}
          onChange={(e) => setCityB(e.target.value)}
          placeholder="ex: Florianópolis"
        />
      </div>

      <button
        className="btn-primary"
        onClick={handleCompare}
        disabled={loading || !cityA || !cityB}
      >
        {loading ? 'Comparando...' : 'Comparar Cidades'}
      </button>

      {comparison && (
        <>
          <div className="comparison-grid">
            <div className="comparison-card">
              <h3>{comparison.city_a.name}</h3>
              <p>
                {comparison.city_a.region && `${comparison.city_a.region}, `}
                {comparison.city_a.country}
              </p>
              {comparison.city_a.weather_icon && (
                <img
                  src={comparison.city_a.weather_icon}
                  alt="Weather icon"
                  className="weather-icon"
                  style={{ filter: 'brightness(0) invert(1)' }}
                />
              )}
              <div className="temperature">{comparison.city_a.temperature}°C</div>
              <p>{comparison.city_a.description}</p>
              <div className="weather-details" style={{ marginTop: '20px' }}>
                <div className="weather-detail-item">
                  <label>Sensação</label>
                  <div className="value">{comparison.city_a.feels_like}°C</div>
                </div>
                <div className="weather-detail-item">
                  <label>Umidade</label>
                  <div className="value">{comparison.city_a.humidity}%</div>
                </div>
                <div className="weather-detail-item">
                  <label>Vento</label>
                  <div className="value">{comparison.city_a.wind_speed} km/h</div>
                </div>
              </div>
            </div>

            <div className="comparison-card">
              <h3>{comparison.city_b.name}</h3>
              <p>
                {comparison.city_b.region && `${comparison.city_b.region}, `}
                {comparison.city_b.country}
              </p>
              {comparison.city_b.weather_icon && (
                <img
                  src={comparison.city_b.weather_icon}
                  alt="Weather icon"
                  className="weather-icon"
                  style={{ filter: 'brightness(0) invert(1)' }}
                />
              )}
              <div className="temperature">{comparison.city_b.temperature}°C</div>
              <p>{comparison.city_b.description}</p>
              <div className="weather-details" style={{ marginTop: '20px' }}>
                <div className="weather-detail-item">
                  <label>Sensação</label>
                  <div className="value">{comparison.city_b.feels_like}°C</div>
                </div>
                <div className="weather-detail-item">
                  <label>Umidade</label>
                  <div className="value">{comparison.city_b.humidity}%</div>
                </div>
                <div className="weather-detail-item">
                  <label>Vento</label>
                  <div className="value">{comparison.city_b.wind_speed} km/h</div>
                </div>
              </div>
            </div>
          </div>

          <div className="comparison-summary">
            <h3>Resumo da Comparação</h3>
            <p>
              <strong>{comparison.comparison.warmer_city}</strong> está mais quente em{' '}
              <strong>{comparison.comparison.temperature_difference.toFixed(1)}°C</strong>
            </p>
            <p style={{ marginTop: '10px' }}>
              Diferença de umidade: <strong>{comparison.comparison.humidity_difference}%</strong>
            </p>
          </div>
        </>
      )}
    </div>
  );
};

export default WeatherComparison;
