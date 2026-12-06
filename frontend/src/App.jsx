import { useEffect, useState } from 'react';
import { fetchApiTest, fetchProducts } from './services/api';
import './App.css';

function App() {
  const [message, setMessage] = useState('Chargement...');
  const [products, setProducts] = useState([]);

  useEffect(() => {
    fetchApiTest()
      .then((data) => setMessage(data.message))
      .catch(() => setMessage('Erreur de connexion à l\'API'));
  }, []);

  useEffect(() => {
    fetchProducts()
      .then((data) => setProducts(data))
      .catch(() => console.error('Erreur de chargement des produits'));
  }, []);

  return (
    <div>
      <h1>Mon Stock</h1>
      <p>Réponse de l'API Symfony : {message}</p>

      <table>
        <thead>
          <tr>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Quantité</th>
          </tr>
        </thead>
        <tbody>
          {products.map((product) => (
            <tr
              key={product.id}
              className={product.quantity <= product.minQuantity ? 'low-stock' : ''}
            >
              <td>{product.name}</td>
              <td>{product.category}</td>
              <td>{product.price} €</td>
              <td>{product.quantity}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export default App;