import api from "./api";

/**
 * Service to handle chart-related API requests.
 */
export const chartService = {
  /**
   * Fetch all charts for the authenticated user.
   */
  async getAll() {
    const response = await api.get("/charts");
    return response.data;
  },

  /**
   * Fetch a single chart by ID.
   */
  async getById(id) {
    const response = await api.get(`/charts/${id}`);
    return response.data;
  },

  /**
   * Create a new chart.
   */
  async create(chartData) {
    const response = await api.post("/charts", chartData);
    return response.data;
  },

  /**
   * Update an existing chart.
   */
  async update(id, chartData) {
    const response = await api.put(`/charts/${id}`, chartData);
    return response.data;
  },

  /**
   * Delete a chart.
   */
  async delete(id) {
    const response = await api.delete(`/charts/${id}`);
    return response.data;
  },

  /**
   * Publish/Unpublish a chart.
   */
  async togglePublish(id) {
    const response = await api.post(`/charts/${id}/publish`);
    return response.data;
  },
};

export default chartService;
