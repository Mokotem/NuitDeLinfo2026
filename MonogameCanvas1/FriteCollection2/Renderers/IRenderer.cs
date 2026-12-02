using Microsoft.Xna.Framework;
using Microsoft.Xna.Framework.Graphics;

namespace FriteCollection2
{

    public interface IRenderer
    {
        void Draw(SpriteBatch batch, Rectangle rect);
    }
}
