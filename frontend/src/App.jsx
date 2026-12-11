import { useEffect, useState } from 'react';
import { fetchApiTest, fetchProducts, deleteProduct } from './services/api';
import ProductForm from './components/ProductForm';
import './App.css';

function App() {
  const [message, setMessage] = useState('Chargement...');
  const [products, setProducts] = useState([]);
  const [editingProduct, setEditingProduct] = useState(null);

  useEffect(() => {
    fetchApiTest()
      .then((data) => setMessage(data.message))
      .catch(() => setMessage("Erreur de connexion à l'API"));
  }, []);

  const loadProducts = () => {
    fetchProducts()
      .then((data) => setProducts(data))
      .catch(() => console.error('Erreur de chargement des produits'));
  };

  useEffect(() => {
    loadProducts();
  }, []);

  const handleDelete = async (id) => {
    try {
      await deleteProduct(id);
      loadProducts();
    } catch (error) {
      console.error('Erreur lors de la suppression du produit');
    }
  };

  return (
    <div>
      <h1>Mon Stock</h1>
      <ProductForm
        onProductAdded={loadProducts}
        editingProduct={editingProduct}
        onCancelEdit={() => setEditingProduct(null)}
      />
      <p>Réponse de l'API Symfony : {message}</p>

      <table className="product-table">
        <thead>
          <tr>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          {products.map((product) => (
            <tr
              key={product.id}
              className={
                product.quantity <= product.minQuantity ? "low-stock" : ""
              }
            >
              <td>{product.name}</td>
              <td>{product.category}</td>
              <td>{product.price} €</td>
              <td>{product.quantity}</td>
              <td>
                <button
                  className="btn-edit"
                  onClick={() => setEditingProduct(product)}
                  title="Modifier"
                >
                  ✏️
                </button>
                <button
                  className="btn-delete"
                  onClick={() => handleDelete(product.id)}
                  title="Supprimer"
                >
                  🗑️
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export default App;