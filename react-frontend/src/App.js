import React, { useEffect, useState } from "react";
import {
  Container,
  Card,
  CardContent,
  Typography,
  CircularProgress,
  Alert,
} from "@mui/material";

function App() {
  const [posts, setPosts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    // Ganti URL sesuai lokasi WordPress kamu
    fetch("http://localhost:8080/cmd-wordpress/wp-json/wp/v2/posts")
      .then((res) => {
        if (!res.ok) throw new Error("Gagal mengambil data dari WordPress");
        return res.json();
      })
      .then((data) => {
        setPosts(data);
        setLoading(false);
      })
      .catch((err) => {
        setError(err.message);
        setLoading(false);
      });
  }, []);

  if (loading)
    return (
      <Container sx={{ textAlign: "center", mt: 5 }}>
        <CircularProgress />
        <Typography mt={2}>Memuat postingan...</Typography>
      </Container>
    );

  if (error)
    return (
      <Container sx={{ mt: 5 }}>
        <Alert severity="error">{error}</Alert>
      </Container>
    );

  return (
    <Container sx={{ mt: 5 }}>
      <Typography variant="h4" gutterBottom>
        📰 Daftar Postingan WordPress
      </Typography>

      {posts.map((post) => (
        <Card key={post.id} sx={{ mb: 3 }}>
          <CardContent>
            <Typography variant="h6" component="div" gutterBottom>
              {post.title.rendered}
            </Typography>
            <Typography
              variant="body2"
              color="text.secondary"
              dangerouslySetInnerHTML={{ __html: post.excerpt.rendered }}
            />
            <Typography
              sx={{ mt: 1 }}
              variant="caption"
              color="text.secondary"
            >
              Diposting pada {new Date(post.date).toLocaleString()}
            </Typography>
          </CardContent>
        </Card>
      ))}
    </Container>
  );
}

export default App;
