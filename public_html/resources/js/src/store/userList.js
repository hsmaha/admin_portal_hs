const userList = {
  state: {
    userList: [],
  },
  mutations: {
    setUserList(state, newList) {
      state.userList = newList;
    },
  },
}
export default userList