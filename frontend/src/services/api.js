const API_BASE_URL = 'http://localhost:8000';

export async function fetchApiTest() {
  const response = await fetch(`${API_BASE_URL}/api/test`);
  if (!response.ok) {
    throw new Error('Erreur réseau');
  }
  return response.json();
}

export async function fetchProducts() {
  const response = await fetch(`${API_BASE_URL}/api/products`);
  if (!response.ok) {
    throw new Error('Erreur réseau');
  }
  return response.json();
}

export async function fetchCategories() {
  const response = await fetch(`${API_BASE_URL}/api/categories`);
  if (!response.ok) {
    throw new Error('Erreur réseau');
  }
  return response.json();
}

export async function fetchSuppliers() {
  const response = await fetch(`${API_BASE_URL}/api/suppliers`);
  if (!response.ok) {
    throw new Error('Erreur réseau');
  }
  return response.json();
}

export async function createProduct(product) {
  const response = await fetch(`${API_BASE_URL}/api/products`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(product),
  });
  if (!response.ok) {
    throw new Error('Erreur lors de la création');
  }
  return response.json();
} 

export async function deleteProduct(id) {
  const response = await fetch(`${API_BASE_URL}/api/products/${id}`, {
    method: 'DELETE',
  });
  if (!response.ok) {
    throw new Error('Erreur lors de la suppression');
  }
  return true;
}

export async function updateProduct(id, product) {
  const response = await fetch(`${API_BASE_URL}/api/products/${id}`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(product),
  });
  if (!response.ok) {
    throw new Error('Erreur lors de la mise à jour');
  }
  return response.json();
}