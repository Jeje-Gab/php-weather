import { useState, useEffect } from 'react';
import { getWeatherHistory } from '../services/api';

const WeatherHistory = () => {
  const [history, setHistory] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    loadHistory();
  }, []);

  const loadHistory = async () => {
    setLoading(true);
    setError('');

    try {
      const response = await getWeatherHistory();
      if (response.success) {
        setHistory(response.data);
      }
    } catch (err) {
      setError('Erro ao carregar histórico: ' + (err.response?.data?.message || err.message));
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return <div className="loading">Carregando histórico...</div>;
  }

  return (
    <div className="card">
      <h2>Histórico de Consultas</h2>

      {error && <div className="error">{error}</div>}

      {history.length === 0 ? (
        <p style={{ textAlign: 'center', padding: '40px', color: '#718096' }}>
          Nenhum dado salvo ainda. Busque o clima de uma cidade e salve para ver o histórico.
        </p>
      ) : (
        <div className="history-grid">
          {history.map((item) => (
            <div key={item.id} className="history-item">
              <h3>
                {item.city_name}
                {item.city_state && `, ${item.city_state}`}
              </h3>
              <div className="date">
                {new Date(item.queried_at).toLocaleString('pt-BR', {
                  dateStyle: 'medium',
                  timeStyle: 'short',
                })}
              </div>
              <div className="stats">
                <div className="stat">
                  <label>Temperatura</label>
                  <div className="value">{item.temperature}°C</div>
                </div>
                {item.feels_like && (
                  <div className="stat">
                    <label>Sensação</label>
                    <div className="value">{item.feels_like}°C</div>
                  </div>
                )}
                {item.humidity && (
                  <div className="stat">
                    <label>Umidade</label>
                    <div className="value">{item.humidity}%</div>
                  </div>
                )}
                {item.wind_speed && (
                  <div className="stat">
                    <label>Vento</label>
                    <div className="value">{item.wind_speed} km/h</div>
                  </div>
                )}
              </div>
              {item.description && (
                <p style={{ marginTop: '15px', color: '#4a5568' }}>
                  {item.description}
                </p>
              )}
            </div>
          ))}
        </div>
      )}
    </div>
  );
};

export default WeatherHistory;
