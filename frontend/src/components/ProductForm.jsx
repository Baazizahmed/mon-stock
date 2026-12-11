import { useEffect, useState } from 'react';
import {
  fetchCategories,
  fetchSuppliers,
  createProduct,
  updateProduct,
} from '../services/api';


function ProductForm({ onProductAdded, editingProduct, onCancelEdit }) {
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


    const data = {
      ...form,
      price: Number(form.price),
      quantity: Number(form.quantity),
      minQuantity: Number(form.minQuantity),
      categoryId: Number(form.categoryId),
      supplierId: Number(form.supplierId),
    };


    try {
      if (editingProduct) {
        await updateProduct(editingProduct.id, data);
        setMessage('Produit modifié !');
        onCancelEdit();
      } else {
        await createProduct(data);
        setMessage('Produit ajouté !');
        setForm(emptyForm);
      }
      onProductAdded();
    } catch (error) {
      setMessage("Erreur : l'enregistrement a échoué (SKU déjà utilisé ?).");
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


  useEffect(() => {
    if (editingProduct) {
      setForm({
        name: editingProduct.name,
        sku: editingProduct.sku.trim(),
        price: editingProduct.price,
        quantity: editingProduct.quantity,
        minQuantity: editingProduct.minQuantity,
        categoryId: categories.find((c) => c.name === editingProduct.category)?.id ?? '',
        supplierId: suppliers.find((s) => s.name === editingProduct.supplier)?.id ?? '',
      });
    } else {
      setForm(emptyForm);
    }
  }, [editingProduct, categories, suppliers]);


  return (
    <form className="product-form" onSubmit={handleSubmit}>
      <h2>{editingProduct ? 'Modifier le produit' : 'Ajouter un produit'}</h2>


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


      <button type="submit">{editingProduct ? 'Enregistrer' : 'Ajouter'}</button>


      {editingProduct && (
        <button type="button" onClick={onCancelEdit}>Annuler</button>
      )}


      {message && <p>{message}</p>}
    </form>
  );
}


export default ProductForm;