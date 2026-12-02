using Microsoft.Xna.Framework.Graphics;
using Microsoft.Xna.Framework;

namespace FriteCollection2.Entity
{

    public class Object<R> : Space, IDraw where R : Renderer, new()
    {
        protected readonly R renderer;

        public Object() : base()
        {
            renderer = new R();
        }

        public Object(int width, int height) : base(width, height)
        {
            renderer = new R();
        }
        public Object(int size) : this(size, size)
        {

        }

        public Color Color
        {
            get => renderer.Color;
            set => renderer.Color = value;
        }

        public short Layer
        {
            get => renderer.Layer;
            set => renderer.Layer = value;
        }

        public virtual void Draw(SpriteBatch batch)
        {
            renderer.Draw(batch, this.ToScreen());
        }

        public override bool Equals(object obj)
        {
            if (obj is Object<R>)
            {
                return base.Equals(obj);
            }
            return false;
        }

        public override int GetHashCode()
        {
            return Position.GetHashCode();
        }

        public override string ToString()
        {
            return "Object (" + base.ToString() + ", " + renderer.ToString() + ")";
        }

        public void Debug(SpriteBatch batch)
        {
            renderer.Draw(batch, ToScreen(), Color.Red);
        }
    }

    public class Object : Object<TextureRenderer>
    {
        public Object(int width, int height) : base(width, height)
        {

        }

        public Object() : this(32, 32)
        {

        }

        public Object(int size) : this(size, size)
        {

        }

        public Object(Texture2D tex, int width, int height) : this(width, height)
        {
            Texture = tex;
        }
        public Object(Texture2D tex) : this(tex, tex.Width, tex.Height)
        {
            Texture = tex;
        }

        public virtual Texture2D Texture
        {
            get => renderer.Texture;
            set => renderer.Texture = value;
        }
    }

    public class RotatableObject : Object
    {
        public float rotation;
        public Vector2 center;
        private Bounds centerBound;

        public Bounds RotationCenterPoint
        {
            set
            {
                this.centerBound = value;
                UpdateCenterPoint();
            }
        }

        public RotatableObject() : base() { }
        public RotatableObject(Texture2D texture) : base()
        {
            Texture = texture;
        }

        public override Texture2D Texture
        {
            get => base.Texture;
            set
            {
                base.Texture = value;
                this.UpdateCenterPoint();
            }
        }

        public RotatableObject(int width, int height) : base(width, height) { }

        public void UpdateCenterPoint()
        {
            this.center = BoundHelper.BoundToVector(centerBound, renderer.Width, renderer.Height);
        }

        public override void Draw(SpriteBatch batch)
        {
            renderer.Draw(batch, ToScreen(), center, rotation);
        }
    }

}
