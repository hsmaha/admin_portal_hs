const actions = {
  updateUserList({ commit }, newList) {
    commit('setUserList', newList);
  },
  async fetchTargetStatus({ commit }) {
    try {
      const response = await axios.get("/api/admin/target-status"); 
      commit("SET_TARGET_STATUS", response.data); 
    } catch (error) {
      console.error("Error fetching target statuses:", error);
    }
  },
    // /////////////////////////////////////////////
    // COMPONENTS
    // /////////////////////////////////////////////

    // Vertical NavMenu
    updateVerticalNavMenuWidth({ commit }, width) {
      commit('UPDATE_VERTICAL_NAV_MENU_WIDTH', width)
    },

    // VxAutoSuggest
    updateStarredPage({ commit }, payload) {
      commit('UPDATE_STARRED_PAGE', payload)
    },

    // The Navbar
    arrangeStarredPagesLimited({ commit }, list) {
      commit('ARRANGE_STARRED_PAGES_LIMITED', list)
    },
    arrangeStarredPagesMore({ commit }, list) {
      commit('ARRANGE_STARRED_PAGES_MORE', list)
    },

    // /////////////////////////////////////////////
    // UI
    // /////////////////////////////////////////////

    toggleContentOverlay({ commit }) {
      commit('TOGGLE_CONTENT_OVERLAY')
    },
    updateTheme({ commit }, val) {
      commit('UPDATE_THEME', val)
    },

    // /////////////////////////////////////////////
    // User/Account
    // /////////////////////////////////////////////

    updateUserInfo({ commit }, payload) {
      commit('UPDATE_USER_INFO', payload)
    },

    updateAllCounselors({ commit }, counselors) {
      commit('setAllCounselors', counselors)
    },

    updateActiveCounselors({ commit }, counselors) {
      commit('setActiveCounselors', counselors)
    },
}

export default actions
