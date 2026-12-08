import { useEffect, useState } from 'react';
import { fetchCategories, fetchSuppliers, createProduct } from '../services/api';

function ProductForm({ onProductAdded }) {
  const [categories, setCategories] = useState([]);
  const [suppliers, setSuppliers] = useState([]);
  const [message, setMessage] = useState('');

  const emptyForm = {
    name: '',
    sku: '',
    price: '',
    quantity: '',
    minQuantity: '',
    categoryId: '',
    supplierId: '',
  };

  const [form, setForm] = useState(emptyForm);

  const handleChange = (event) => {
    setForm({ ...form, [event.target.name]: event.target.value });
  };

  const handleSubmit = async (event) => {
    event.preventDefault();
    setMessage('');

    try {
      await createProduct({
        ...form,
        price: Number(form.price),
        quantity: Number(form.quantity),
        minQuantity: Number(form.minQuantity),
        categoryId: Number(form.categoryId),
        supplierId: Number(form.supplierId),
      });
      setMessage('Produit ajouté !');
      setForm(emptyForm);
      onProductAdded();
    } catch (error) {
      setMessage("Erreur : le produit n'a pas été ajouté (SKU déjà utilisé ?).");
    }
  };

  useEffect(() => {
    fetchCategories()
      .then((data) => setCategories(data))
      .catch(() => console.error('Erreur de chargement des catégories'));
  }, []);

  useEffect(() => {
    fetchSuppliers()
      .then((data) => setSuppliers(data))
      .catch(() => console.error('Erreur de chargement des fournisseurs'));
  }, []);

  return (
    <form className="product-form" onSubmit={handleSubmit}>
      <h2>Ajouter un produit</h2>

      <label>
        Nom
        <input type="text" name="name" value={form.name} onChange={handleChange} required />
      </label>

      <label>
        SKU
        <input type="text" name="sku" value={form.sku} onChange={handleChange} required />
      </label>

      <label>
        Prix (€)
        <input type="number" step="0.01" name="price" value={form.price} onChange={handleChange} required />
      </label>

      <label>
        Quantité
        <input type="number" name="quantity" value={form.quantity} onChange={handleChange} required />
      </label>

      <label>
        Quantité minimale
        <input type="number" name="minQuantity" value={form.minQuantity} onChange={handleChange} required />
      </label>

      <select name="categoryId" value={form.categoryId} onChange={handleChange} required>
        <option value="">Choisir une catégorie</option>
        {categories.map((category) => (
          <option key={category.id} value={category.id}>
            {category.name}
          </option>
        ))}
      </select>

      <select name="supplierId" value={form.supplierId} onChange={handleChange} required>
        <option value="">Choisir un fournisseur</option>
        {suppliers.map((supplier) => (
          <option key={supplier.id} value={supplier.id}>
            {supplier.name}
          </option>
        ))}
      </select>

      <button type="submit">Ajouter</button>

      {message && <p>{message}</p>}
    </form>
  );
}

export default ProductForm;