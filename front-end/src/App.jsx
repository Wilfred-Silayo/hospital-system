import { BrowserRouter, Route, Routes } from "react-router-dom"
import Public from "./config/Public"
import Protected from "./config/Protected"
import Login from "./pages/Login"

function App() {

  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Public><Login/></Public>}/>
        <Route path="/login" element={<Public><Login/></Public>}/>

        <Route path="/register" element={<Protected><Login/></Protected>}/>
        <Route path="/logout" element={<Protected><Login/></Protected>}/>

        {/* Inquiry */}
        <Route path="/induiry" element={<Protected><Login/></Protected>}/>
      </Routes>
    </BrowserRouter>
  )
}

export default App
