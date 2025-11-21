import { useState } from 'react';
import WeatherSearch from './components/WeatherSearch';
import WeatherHistory from './components/WeatherHistory';
import WeatherComparison from './components/WeatherComparison';
import './styles/App.css';

function App() {
  const [activeTab, setActiveTab] = useState('search');

  return (
    <div className="container">
      <header>
        <h1>Consulta de Clima</h1>
        <p>Busque a previsão do tempo por CEP ou nome da cidade</p>
      </header>

      <div className="tabs">
        <button
          className={`tab-button ${activeTab === 'search' ? 'active' : ''}`}
          onClick={() => setActiveTab('search')}
        >
          Buscar Clima
        </button>
        <button
          className={`tab-button ${activeTab === 'history' ? 'active' : ''}`}
          onClick={() => setActiveTab('history')}
        >
          Histórico
        </button>
        <button
          className={`tab-button ${activeTab === 'compare' ? 'active' : ''}`}
          onClick={() => setActiveTab('compare')}
        >
          Comparar Cidades
        </button>
      </div>

      {activeTab === 'search' && <WeatherSearch />}
      {activeTab === 'history' && <WeatherHistory />}
      {activeTab === 'compare' && <WeatherComparison />}
    </div>
  );
}

export default App;
